<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Processor;

use App\Domain\Charge\Processor\ChargeProcessor;
use App\Domain\Charge\Processor\Event\ChargeUpdatedEvent;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final class ChargeProcessorTest extends TestCase
{
    private EntityManagerInterface|MockObject|null $em = null;
    private MessageBusInterface|MockObject|null $bus = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->em = self::createMock(EntityManagerInterface::class);
        $this->bus = self::createMock(MessageBusInterface::class);
    }

    public function tearDown(): void
    {
        $this->em = null;
        $this->bus = null;
        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notOkStatusDataProvider')]
    public function testInvokeWhenStatusIsNotOkAndCapturedAtIsNullDoNothing(
        CheckoutChargeStatus $status
    ): void {
        $charge = $this->createCharge();
        $charge->method('getStatus')
            ->willReturn($status);

        $charge->method('getCapturedAt')
            ->willReturn(null);

        $charge->expects(self::never())
            ->method('setCapturedAtNow');

        $this->expectsCalls();
        $this->createProcessor()->update($charge);
    }

    /**
     * @return iterable<string, array<CheckoutChargeStatus>>
     */
    public static function notAuthorizeDataProvider(): iterable
    {
        foreach (CheckoutChargeStatus::cases() as $status) {
            if (!$status->isAuthorized()) {
                yield "with status $status->value" => [
                    $status,
                ];
            }
        }
    }

    /**
     * @return iterable<string, array<CheckoutChargeStatus>>
     */
    public static function notOkStatusDataProvider(): iterable
    {
        foreach (CheckoutChargeStatus::cases() as $status) {
            if (!$status->isOk()) {
                yield "with status $status->value" => [
                    $status,
                ];
            }
        }
    }

    /**
     * @throws Exception
     */
    private function createCharge(): CheckoutCharge|MockObject
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getId')->willReturn(1);

        return $charge;
    }

    private function createProcessor(): ChargeProcessor
    {
        return new ChargeProcessor(
            $this->em,
            $this->bus
        );
    }

    private function expectsCalls(): void
    {
        $this->em->expects(self::once())
            ->method('flush');

        $this->bus->expects(self::once())
            ->method('dispatch')
            ->with(self::isInstanceOf(ChargeUpdatedEvent::class))
            ->willReturn(new Envelope(new \stdClass()));
    }
}
