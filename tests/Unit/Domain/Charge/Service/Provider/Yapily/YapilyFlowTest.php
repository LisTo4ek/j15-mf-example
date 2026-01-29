<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Provider\Yapily;

use App\Domain\Charge\Service\Provider\Yapily\YapilyCommandBuilder;
use App\Domain\Charge\Service\Provider\Yapily\YapilyFlow;
use App\Domain\Charge\Service\Provider\Yapily\YapilyTransactionBuilder;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Currency;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Yapily\Command\YapilyCheckCommand;
use App\Provider\Yapily\Command\YapilyPayCommand;
use App\Provider\Yapily\Dto\YapilyResultDto;
use App\Provider\Yapily\Enum\YapilyStatus;
use App\Provider\Yapily\YapilyService;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class YapilyFlowTest extends TestCase
{
    private YapilyService|MockObject|null $providerService = null;
    private YapilyCommandBuilder|MockObject|null $commandBuilder = null;
    private YapilyTransactionBuilder|MockObject|null $transactionBuilder = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->providerService = $this->createMock(YapilyService::class);
        $this->commandBuilder = $this->createMock(YapilyCommandBuilder::class);
        $this->transactionBuilder = $this->createMock(YapilyTransactionBuilder::class);
    }

    protected function tearDown(): void
    {
        $this->providerService = null;
        $this->commandBuilder = null;
        $this->transactionBuilder = null;
        parent::tearDown();
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     * @throws Exception
     */
    #[Test]
    public function testPay(): void
    {
        $amount = 2233.22;
        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getAmount')->willReturn($amount);

        $transaction = new TransactionDto(
            type: TransactionType::CAPTURE,
            status: TransactionStatus::CREATED,
            amount: $amount,
        );

        $command = new YapilyPayCommand(
            'key',
            'ref',
            $amount,
            Currency::GBP,
        );

        $this->commandBuilder->expects(self::once())
            ->method('pay')
            ->with($charge)
            ->willReturn($command);

        $this->providerService->expects(self::once())
            ->method('setConfig');

        $result = YapilyResultDto::create(
            status: YapilyStatus::PENDING,
        );

        $this->providerService->expects(self::once())
            ->method('createHostedRequest')
            ->with($command)
            ->willReturn($result);

        $this->transactionBuilder->expects(self::once())
            ->method('fromResult')
            ->with(TransactionType::CAPTURE, $amount, $result)
            ->willReturn($transaction);

        $transactions = [];

        $service = $this->createService();
        $actual = $service->pay($charge, $transactions);

        self::assertSame($result, $actual);
        self::assertSame([$transaction], $transactions);
    }

    /**
     * @throws ProviderConstraintViolationException
     * @throws Exception
     */
    #[Test]
    public function testCheck(): void
    {
        $amount = 2233.22;
        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getAmount')->willReturn($amount);

        $transaction = new TransactionDto(
            type: TransactionType::CAPTURE,
            status: TransactionStatus::CREATED,
            amount: $amount,
        );

        $command = new YapilyCheckCommand(
            'ref',
        );

        $this->commandBuilder->expects(self::once())
            ->method('check')
            ->with($charge)
            ->willReturn($command);

        $this->providerService->expects(self::once())
            ->method('setConfig');

        $result = YapilyResultDto::create(
            status: YapilyStatus::PENDING,
        );

        $this->providerService->expects(self::once())
            ->method('checkStatus')
            ->with($command)
            ->willReturn($result);

        $this->transactionBuilder->expects(self::once())
            ->method('fromResult')
            ->with(TransactionType::CAPTURE, $amount, $result)
            ->willReturn($transaction);

        $transactions = [];

        $service = $this->createService();
        $actual = $service->check($charge, $transactions);

        self::assertSame($result, $actual);
        self::assertSame([$transaction], $transactions);
    }

    /**
     * @throws ProviderConstraintViolationException
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenNotFoundRefWillReturnFailed(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $this->commandBuilder->expects(self::once())
            ->method('check')
            ->with($charge)
            ->willReturn(null);

        $this->providerService->expects(self::never())
            ->method('setConfig');

        $this->providerService->expects(self::never())
            ->method('checkStatus');

        $this->transactionBuilder->expects(self::never())
            ->method('fromResult');

        $transactions = [];

        $service = $this->createService();
        $actual = $service->check($charge, $transactions);

        self::assertSame(YapilyStatus::FAILED, $actual->status);
        self::assertSame([], $transactions);
    }

    private function createService(): YapilyFlow
    {
        return new YapilyFlow(
            $this->providerService,
            $this->commandBuilder,
            $this->transactionBuilder,
        );
    }
}
