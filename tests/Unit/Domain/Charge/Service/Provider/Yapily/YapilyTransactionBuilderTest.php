<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Provider\Yapily;

use App\Domain\Charge\Service\Provider\Yapily\YapilyStatusMapper;
use App\Domain\Charge\Service\Provider\Yapily\YapilyTransactionBuilder;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Yapily\Dto\YapilyResultDto;
use App\Provider\Yapily\Enum\YapilyIsoStatus;
use App\Provider\Yapily\Enum\YapilyStatus;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class YapilyTransactionBuilderTest extends TestCase
{
    private YapilyStatusMapper|MockObject|null $statusMapper = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->statusMapper = $this->createMock(YapilyStatusMapper::class);
    }

    protected function tearDown(): void
    {
        $this->statusMapper = null;
        parent::tearDown();
    }

    #[Test]
    public function testFromResultWhenExpired(): void
    {
        $type = TransactionType::CAPTURE;
        $amount = 199.99;
        $paymentRequestId = 'paymentRequestId';

        $result = YapilyResultDto::create(
            paymentRequestId: $paymentRequestId,
            authorisationExpiresAt: (new \DateTimeImmutable('yesterday')),
        );

        $this->statusMapper->expects(self::never())
            ->method('matchStatus');

        $service = $this->createService();
        $transactionDto = $service->fromResult($type, $amount, $result);

        self::assertSame($type, $transactionDto->type);
        self::assertSame($amount, $transactionDto->amount);
        self::assertSame($paymentRequestId, $transactionDto->providerRefId);
        self::assertSame('Authorisation expired', $transactionDto->declineReason);
        self::assertSame(TransactionStatus::FAILED, $transactionDto->status);
    }

    #[Test]
    public function testFromResultWhenStatusTake(): void
    {
        $type = TransactionType::CAPTURE;
        $amountBase = 100.00;
        $amount = 199.99;
        $paymentRequestId = 'paymentRequestId';
        $transactionStatus = TransactionStatus::SUCCESS;

        $result = YapilyResultDto::create(
            status: YapilyStatus::COMPLETED,
            isoStatus: YapilyIsoStatus::AcceptedSettlementCompleted,
            paymentRequestId: $paymentRequestId,
            amount: $amount,
        );

        $this->statusMapper->expects(self::once())
            ->method('matchStatus')
            ->with($result->status, $result->isoStatus)
            ->willReturn($transactionStatus);

        $service = $this->createService();
        $transactionDto = $service->fromResult($type, $amountBase, $result);

        self::assertSame($type, $transactionDto->type);
        self::assertSame($amount, $transactionDto->amount);
        self::assertSame($paymentRequestId, $transactionDto->providerRefId);
        self::assertNull($transactionDto->declineReason);
        self::assertSame($transactionStatus, $transactionDto->status);
    }

    private function createService(): YapilyTransactionBuilder
    {
        return new YapilyTransactionBuilder($this->statusMapper);
    }
}
