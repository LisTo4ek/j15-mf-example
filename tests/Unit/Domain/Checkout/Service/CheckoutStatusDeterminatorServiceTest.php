<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Checkout\Service\CheckoutStatusDeterminatorService;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutStatusDeterminatorServiceTest extends TestCase
{
    private ?CheckoutStatusDeterminatorService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new CheckoutStatusDeterminatorService();
    }

    protected function tearDown(): void
    {
        $this->service = null;

        parent::tearDown();
    }

    /**
     * @param array<CheckoutCharge> $charges
     *
     * @throws Exception
     */
    #[Test]
    #[DataProvider('dataDetermine')]
    public function testDetermine(array $charges, CheckoutStatus $startStatus, CheckoutStatus $expected): void
    {
        $holder = self::createMock(Checkout::class);
        $holder->method('getCharges')
            ->willReturn(new ArrayCollection($charges));
        $holder->method('getStatus')
            ->willReturn($startStatus);

        $status = $this->service->determine($holder);

        self::assertEquals($expected, $status);
    }

    /**
     * @return iterable<string, array{array<CheckoutCharge>, CheckoutStatus, CheckoutStatus}>
     */
    public static function dataDetermine(): iterable
    {
        $charges = [];
        foreach (CheckoutChargeStatus::cases() as $status) {
            foreach (CheckoutChargeType::cases() as $type) {
                /** @var CheckoutCharge|MockInterface $charge */
                $charge = \Mockery::spy(CheckoutCharge::class);
                $charge->shouldReceive('getStatus')->andReturn($status);
                $charge->shouldReceive('getType')->andReturn($type);
                $charges[$status->value][$type->value] = $charge;
            }
        }

        foreach (CheckoutStatus::cases() as $checkoutStatus) {
            if (CheckoutStatus::CANCELED === $checkoutStatus) {
                $expected = CheckoutStatus::CANCELED;
            } else {
                $expected = CheckoutStatus::CREATED;
            }

            yield 'empty-charges-' . $checkoutStatus->value => [[], $checkoutStatus, $expected];
        }

        foreach ($charges as $status => $chargesTypes) {
            foreach ($chargesTypes as $type => $charge) {
                yield 'cancelled-checkout-' . $status . '-' . $type => [
                    [$charge],
                    CheckoutStatus::CANCELED,
                    CheckoutStatus::CANCELED,
                ];
            }
        }

        // CANCELED

        yield 'CANCELED-1' => [
            [$charges[CheckoutChargeStatus::CANCELED->value][CheckoutChargeType::PAYMENT->value]],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::CANCELED,
        ];
        yield 'CANCELED-2' => [
            [$charges[CheckoutChargeStatus::CANCELED->value][CheckoutChargeType::PAYMENT->value]],
            CheckoutStatus::CREATED,
            CheckoutStatus::CANCELED,
        ];

        // CREATED

        yield 'CREATED-1' => [
            [$charges[CheckoutChargeStatus::CANCELED->value][CheckoutChargeType::VERIFICATION->value]],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::CREATED,
        ];
        yield 'CREATED-2' => [
            [$charges[CheckoutChargeStatus::CANCELED->value][CheckoutChargeType::VERIFICATION->value]],
            CheckoutStatus::CREATED,
            CheckoutStatus::CREATED,
        ];
        yield 'CREATED-3' => [
            [$charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value]],
            CheckoutStatus::CREATED,
            CheckoutStatus::CREATED,
        ];
        yield 'CREATED-4' => [
            [$charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value]],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::CREATED,
        ];
        yield 'CREATED-5' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::CREATED,
        ];
        yield 'CREATED-6' => [
            [
                $charges[CheckoutChargeStatus::PENDING->value][CheckoutChargeType::VERIFICATION->value],
                $charges[CheckoutChargeStatus::VOIDED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::CREATED,
        ];
        yield 'CREATED-7' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::CREATED,
        ];

        // OK

        yield 'OK-1' => [
            [$charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value]],
            CheckoutStatus::CREATED,
            CheckoutStatus::OK,
        ];
        yield 'OK-2' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::OK,
        ];
        yield 'OK-3' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::OK,
        ];
        yield 'OK-4' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::VERIFICATION->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::OK,
        ];
        yield 'OK-5' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::OK,
            CheckoutStatus::OK,
        ];
        yield 'OK-6' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::PENDING->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::OK,
            CheckoutStatus::OK,
        ];
        yield 'OK-7' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::AUTHORIZED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::OK,
            CheckoutStatus::OK,
        ];

        // INITIALIZED

        yield 'INITIALIZED-1' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::INITIALIZED,
        ];

        yield 'INITIALIZED-2' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::INITIALIZED,
        ];
        yield 'INITIALIZED-3' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::INITIALIZED,
        ];
        yield 'INITIALIZED-4' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::INITIALIZED,
        ];
        yield 'INITIALIZED-5' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::VERIFICATION->value],
            ],
            CheckoutStatus::PENDING,
            CheckoutStatus::INITIALIZED,
        ];

        // FAILED

        yield 'FAILED-1' => [
            [
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::FAILED,
        ];
        yield 'FAILED-2' => [
            [
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::FAILED,
        ];

        yield 'FAILED-4' => [
            [
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::VOIDED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::FAILED,
        ];
        yield 'FAILED-5' => [
            [
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::FAILED,
        ];

        // PENDING

        yield 'PENDING-1' => [
            [
                $charges[CheckoutChargeStatus::PENDING->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-4' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-5' => [
            [
                $charges[CheckoutChargeStatus::CREATED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::PENDING->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-6' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-7' => [
            [
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::AUTHORIZED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-8' => [
            [
                $charges[CheckoutChargeStatus::AUTHORIZED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::AUTHORIZED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-9' => [
            [
                $charges[CheckoutChargeStatus::VOIDED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::VOIDED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-10' => [
            [
                $charges[CheckoutChargeStatus::VOIDED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::OK->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
        yield 'PENDING-11' => [
            [
                $charges[CheckoutChargeStatus::FAILED->value][CheckoutChargeType::PAYMENT->value],
                $charges[CheckoutChargeStatus::AUTHORIZED->value][CheckoutChargeType::PAYMENT->value],
            ],
            CheckoutStatus::CREATED,
            CheckoutStatus::PENDING,
        ];
    }
}
