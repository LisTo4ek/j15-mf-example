<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Provider\Affirm;

use App\Domain\Charge\Service\Provider\Affirm\AffirmCommandBuilder;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Charge\Service\Provider\Affirm\AffirmTransactionBuilder;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\TransactionType;
use App\Entity\PaymentAffirm;
use App\Entity\ProviderAccount;
use App\Entity\Transaction;
use App\Provider\Affirm\AffirmService;
use App\Provider\Affirm\Command\FetchCommand;
use App\Provider\Affirm\Dto\AffirmChargeDto;
use App\Provider\Affirm\Dto\AffirmErrorDto;
use App\Provider\Affirm\Enum\AffirmStatus;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AffirmFlowTest extends TestCase
{
    private AffirmCommandBuilder|MockObject|null $commandBuilder = null;
    private AffirmService|MockObject|null $service = null;
    private AffirmTransactionBuilder|MockObject|null $transactionBuilder = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->commandBuilder = $this->createMock(AffirmCommandBuilder::class);
        $this->service = $this->createMock(AffirmService::class);
        $this->transactionBuilder = $this->createMock(AffirmTransactionBuilder::class);
    }

    protected function tearDown(): void
    {
        $this->commandBuilder = null;
        $this->service = null;
        $this->transactionBuilder = null;

        parent::tearDown();
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenNoAuthWillDoNothing(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn(null);

        $this->commandBuilder->expects(self::never())
            ->method('fetch');

        $this->transactionBuilder->expects(self::never())
            ->method('build');

        $this->service->expects(self::never())
            ->method('fetch');

        $this->service->expects(self::never())
            ->method('setConfig');

        $result = $this->createService()->check($charge);

        self::assertNull($result);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenNoAuthRefIdWillDoNothing(): void
    {
        $transaction = $this->createMock(Transaction::class);
        $transaction->expects(self::once())
            ->method('getProviderRefId')
            ->willReturn('');

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn($transaction);

        $this->commandBuilder->expects(self::never())
            ->method('fetch');

        $this->transactionBuilder->expects(self::never())
            ->method('build');

        $this->service->expects(self::never())
            ->method('fetch');

        $this->service->expects(self::never())
            ->method('setConfig');

        $result = $this->createService()->check($charge);

        self::assertNull($result);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenNoAffirmDetailsWillDoNothing(): void
    {
        $transaction = $this->createMock(Transaction::class);
        $transaction->expects(self::once())
            ->method('getProviderRefId')
            ->willReturn('Test');

        $payment = $this->createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentAffirm')
            ->willReturn(null);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn($transaction);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::never())
            ->method('getProviderAccount');

        $this->commandBuilder->expects(self::never())
            ->method('fetch');

        $this->transactionBuilder->expects(self::never())
            ->method('build');

        $this->service->expects(self::never())
            ->method('fetch');

        $this->service->expects(self::never())
            ->method('setConfig');

        $result = $this->createService()->check($charge);

        self::assertNull($result);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenNoProviderSettingsWillDoNothing(): void
    {
        $transaction = $this->createMock(Transaction::class);
        $transaction->expects(self::once())
            ->method('getProviderRefId')
            ->willReturn('Test');

        $paymentAffirm = $this->createMock(PaymentAffirm::class);

        $payment = $this->createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentAffirm')
            ->willReturn($paymentAffirm);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn($transaction);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::once())
            ->method('getProviderAccount')
            ->willReturn(null);

        $this->commandBuilder->expects(self::never())
            ->method('fetch');

        $this->transactionBuilder->expects(self::never())
            ->method('build');

        $this->service->expects(self::never())
            ->method('fetch');

        $this->service->expects(self::never())
            ->method('setConfig');

        $result = $this->createService()->check($charge);

        self::assertNull($result);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenSettingsInvalidWillThrownException(): void
    {
        $chargeId = 'Test';

        $transaction = $this->createMock(Transaction::class);
        $transaction->expects(self::once())
            ->method('getProviderRefId')
            ->willReturn($chargeId);

        $paymentAffirm = $this->createMock(PaymentAffirm::class);

        $account = $this->createMock(ProviderAccount::class);

        $payment = $this->createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentAffirm')
            ->willReturn($paymentAffirm);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn($transaction);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::exactly(2))
            ->method('getProviderAccount')
            ->willReturn($account);

        $command = FetchCommand::create($chargeId);
        $this->commandBuilder->expects(self::once())
            ->method('fetch')
            ->with($chargeId)
            ->willReturn($command);

        $this->service->expects(self::once())
            ->method('setConfig')
            ->willThrowException(new ProviderConfigurationException());

        $this->expectException(ProviderConfigurationException::class);

        $this->transactionBuilder->expects(self::never())
            ->method('build');

        $this->service->expects(self::never())
            ->method('fetch');

        $this->createService()->check($charge);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenServiceReturnErrorResponseWillReturnNull(): void
    {
        $chargeId = 'Test';

        $transaction = $this->createMock(Transaction::class);
        $transaction->expects(self::once())
            ->method('getProviderRefId')
            ->willReturn($chargeId);

        $paymentAffirm = $this->createMock(PaymentAffirm::class);

        $account = $this->createMock(ProviderAccount::class);

        $payment = $this->createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentAffirm')
            ->willReturn($paymentAffirm);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn($transaction);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::exactly(2))
            ->method('getProviderAccount')
            ->willReturn($account);

        $command = FetchCommand::create($chargeId);
        $this->commandBuilder->expects(self::once())
            ->method('fetch')
            ->with($chargeId)
            ->willReturn($command);

        $this->service->expects(self::once())
            ->method('setConfig');

        $this->transactionBuilder->expects(self::never())
            ->method('build');

        $dto = new AffirmErrorDto('Test', true, false);

        $this->service->expects(self::once())
            ->method('fetch')
            ->with($command)
            ->willReturn($dto);

        $result = $this->createService()->check($charge);

        self::assertNull($result);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws Exception
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function checkWhenServiceReturnResponseWillReturnResultWithTransactions(): void
    {
        $chargeId = 'Test';

        $transaction = $this->createMock(Transaction::class);
        $transaction->expects(self::once())
            ->method('getProviderRefId')
            ->willReturn($chargeId);

        $paymentAffirm = $this->createMock(PaymentAffirm::class);

        $account = $this->createMock(ProviderAccount::class);

        $payment = $this->createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentAffirm')
            ->willReturn($paymentAffirm);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::AUTHORIZATION)
            ->willReturn($transaction);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::exactly(2))
            ->method('getProviderAccount')
            ->willReturn($account);

        $command = FetchCommand::create($chargeId);
        $this->commandBuilder->expects(self::once())
            ->method('fetch')
            ->with($chargeId)
            ->willReturn($command);

        $this->service->expects(self::once())
            ->method('setConfig');

        $dto = new AffirmChargeDto(
            $chargeId,
            AffirmStatus::AUTHORIZED,
            100,
            0,
            new \DateTimeImmutable()
        );

        $this->service->expects(self::once())
            ->method('fetch')
            ->with($command)
            ->willReturn($dto);

        $transactions = [1, 2, 6];

        $this->transactionBuilder->expects(self::once())
            ->method('build')
            ->with($dto, null, $chargeId)
            ->willReturn($transactions);

        $result = $this->createService()->check($charge);

        self::assertSame($transactions, $result->transactions);
        self::assertNull($result->threeDSecureStatus);
        self::assertNull($result->nextStep);
        self::assertFalse($result->notFound);
        self::assertFalse($result->isFinalStatus);
    }

    private function createService(): AffirmFlow
    {
        return new AffirmFlow(
            $this->commandBuilder,
            $this->service,
            $this->transactionBuilder,
        );
    }
}
