<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize;

use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\Authorize\PaymentOptionManualProviderService;
use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Collection\TransactionCollection;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\ProviderRule;
use App\Entity\Transaction;
use App\Service\InMemoryStorage\InMemoryPropertyHelper;
use App\Service\InMemoryStorage\InMemoryStorageService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class AuthorizeServiceTest extends TestCase
{
    /** @var array<AuthorizeServiceInterface>|null */
    private ?array $services = null;
    private ProviderRuleServiceInterface|MockObject|null $providerRuleService = null;
    private ChargeUpdateService|MockObject|null $chargeUpdateService = null;
    private ChargeProcessService|MockObject|null $chargeProcessService = null;
    private InMemoryStorageService|MockObject|null $inMemoryStorageService = null;
    private InMemoryPropertyHelper|MockObject|null $inMemoryPropertyHelper = null;
    private PaymentOptionManualProviderService|MockObject|null $paymentOptionManualProviderService = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->services = [];
        $this->providerRuleService = self::createMock(ProviderRuleServiceInterface::class);
        $this->chargeUpdateService = self::createMock(ChargeUpdateService::class);
        $this->chargeProcessService = self::createMock(ChargeProcessService::class);
        $this->inMemoryStorageService = self::createMock(InMemoryStorageService::class);
        $this->inMemoryPropertyHelper = self::createMock(InMemoryPropertyHelper::class);
        $this->paymentOptionManualProviderService = self::createMock(PaymentOptionManualProviderService::class);
    }

    public function tearDown(): void
    {
        $this->services = null;
        $this->providerRuleService = null;
        $this->chargeUpdateService = null;
        $this->chargeProcessService = null;
        $this->inMemoryStorageService = null;
        $this->inMemoryPropertyHelper = null;
        $this->paymentOptionManualProviderService = null;

        parent::tearDown();
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenPassCustomProviderAndServiceForProviderNotFoundWillReturnFalse(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $customProvider = Provider::AMEX;
        $returnUrl = 'some_url';

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, $customProvider, $returnUrl);

        $this->chargeUpdateService->expects(self::once())
            ->method('pendingCharge')
            ->with($charge, $customProvider, true);

        $this->providerRuleService->expects(self::never())
            ->method('determineRulesSequence');

        $this->paymentOptionManualProviderService->expects(self::never())
            ->method('isSupported');

        $result = $this->createService()
            ->authorize($charge, $customProvider, $returnUrl);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenPassCustomProviderAndProviderReturnFailedWillReturnFalse(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $customProvider = Provider::AMEX;
        $returnUrl = 'some_url';

        $authorizeResultDto = AuthorizeResultDto::create(
            [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::FAILED)]
        );

        $service = self::createMock(AuthorizeServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->with($charge, $customProvider)
            ->willReturn(true);

        $service->expects(self::once())
            ->method('authorize')
            ->with($charge)
            ->willReturn($authorizeResultDto);

        $this->services[] = $service;

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, $customProvider, $returnUrl);

        $this->chargeUpdateService->expects(self::once())
            ->method('pendingCharge')
            ->with($charge);

        $transaction = new Transaction($charge, TransactionType::AUTHORIZATION, 10.0, $customProvider);
        $transaction->setStatus($authorizeResultDto->transactions[0]->status);

        $charge->method('getTransactions')
            ->willReturn(new TransactionCollection([$transaction]));

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, $authorizeResultDto);

        $this->providerRuleService->expects(self::never())
            ->method('determineRulesSequence');

        $this->paymentOptionManualProviderService->expects(self::never())
            ->method('isSupported');

        $result = $this->createService()
            ->authorize($charge, $customProvider, $returnUrl);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenPassCustomProviderAndProviderReturnSuccessWillReturnTrue(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $customProvider = Provider::AMEX;
        $returnUrl = 'some_url';

        $authorizeResultDto = AuthorizeResultDto::create(
            [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::PENDING)]
        );

        $service = self::createMock(AuthorizeServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->with($charge, $customProvider)
            ->willReturn(true);

        $service->expects(self::once())
            ->method('authorize')
            ->with($charge)
            ->willReturn($authorizeResultDto);

        $this->services[] = $service;

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, $customProvider, $returnUrl);

        $this->chargeUpdateService->expects(self::once())
            ->method('pendingCharge')
            ->with($charge);

        $transaction = new Transaction($charge, TransactionType::AUTHORIZATION, 10.0, $customProvider);
        $transaction->setStatus($authorizeResultDto->transactions[0]->status);

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, $authorizeResultDto);

        $this->providerRuleService->expects(self::never())
            ->method('determineRulesSequence');

        $this->paymentOptionManualProviderService->expects(self::never())
            ->method('isSupported');

        $this->chargeProcessService->expects(self::once())
            ->method('process')
            ->with($charge, $authorizeResultDto, false)
            ->willReturnCallback(
                static function (CheckoutCharge|MockObject $charge) use ($transaction): void {
                    $charge->method('getTransactions')
                        ->willReturn(new TransactionCollection([$transaction]));
                }
            );

        $result = $this->createService()
            ->authorize($charge, $customProvider, $returnUrl);

        self::assertTrue($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenServiceForProviderNotFoundWillReturnFalse(): void
    {
        $provider = Provider::PAYNT;
        $po = PaymentOption::CARD;
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')->willReturn($po);

        $returnUrl = 'some_url';

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, null, $returnUrl);

        $providerRule = new ProviderRule(PaymentOption::CARD, null, $provider);

        $this->providerRuleService->expects(self::once())
            ->method('determineRulesSequence')
            ->willReturn([$providerRule]);

        $this->paymentOptionManualProviderService->expects(self::once())
            ->method('isSupported')
            ->with($po)
            ->willReturn(true);

        $matcher = self::exactly(2);
        $this->chargeUpdateService->expects($matcher)
            ->method('pendingCharge')
            ->willReturnCallback(function ($c1, $p1, $t1) use ($matcher, $charge, $provider) {
                self::assertEquals($charge, $c1);
                switch ($matcher->numberOfInvocations()) {
                    case 1:
                        self::assertEquals($provider, $p1);
                        self::assertTrue($t1);
                        break;
                    case 2:
                        self::assertEquals(Provider::MANUAL, $p1);
                        self::assertFalse($t1);
                        break;
                }
            });

        $result = $this->createService()
            ->authorize($charge, null, $returnUrl);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenServiceForProviderFoundAndProviderReturnFailedWillReturnFalse(): void
    {
        $provider = Provider::PAYNT;
        $po = PaymentOption::CARD;
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')->willReturn($po);

        $returnUrl = 'some_url';

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, null, $returnUrl);

        $providerRule = new ProviderRule(PaymentOption::CARD, null, $provider);

        $this->providerRuleService->expects(self::once())
            ->method('determineRulesSequence')
            ->willReturn([$providerRule]);

        $authorizeResultDto = AuthorizeResultDto::create(
            [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::FAILED)]
        );

        $service = self::createMock(AuthorizeServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->with($charge, $provider)
            ->willReturn(true);

        $service->expects(self::once())
            ->method('authorize')
            ->with($charge)
            ->willReturn($authorizeResultDto);

        $this->paymentOptionManualProviderService->expects(self::once())
            ->method('isSupported')
            ->with($po)
            ->willReturn(true);

        $this->services[] = $service;

        $matcher = self::exactly(2);
        $this->chargeUpdateService->expects($matcher)
            ->method('pendingCharge')
            ->willReturnCallback(function ($c1, $p1, $t1) use ($matcher, $charge, $provider) {
                self::assertEquals($charge, $c1);
                switch ($matcher->numberOfInvocations()) {
                    case 1:
                        self::assertEquals($provider, $p1);
                        self::assertTrue($t1);
                        break;
                    case 2:
                        self::assertEquals(Provider::MANUAL, $p1);
                        self::assertFalse($t1);
                        break;
                }
            });

        $transaction = new Transaction($charge, TransactionType::AUTHORIZATION, 10.0, $provider);
        $transaction->setStatus($authorizeResultDto->transactions[0]->status);

        $charge->method('getTransactions')
            ->willReturn(new TransactionCollection([$transaction]));

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, $authorizeResultDto);

        $result = $this->createService()
            ->authorize($charge, null, $returnUrl);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenProviderReturnFailedAndNotSupportedAutoManualWillReturnFalse(): void
    {
        $provider = Provider::PAYNT;
        $po = PaymentOption::PAY_BY_BANK;
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')->willReturn($po);

        $returnUrl = 'some_url';

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, null, $returnUrl);

        $providerRule = new ProviderRule(PaymentOption::CARD, null, $provider);

        $this->providerRuleService->expects(self::once())
            ->method('determineRulesSequence')
            ->willReturn([$providerRule]);

        $authorizeResultDto = AuthorizeResultDto::create(
            [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::FAILED)]
        );

        $service = self::createMock(AuthorizeServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->with($charge, $provider)
            ->willReturn(true);

        $service->expects(self::once())
            ->method('authorize')
            ->with($charge)
            ->willReturn($authorizeResultDto);

        $this->paymentOptionManualProviderService->expects(self::once())
            ->method('isSupported')
            ->with($po)
            ->willReturn(false);

        $this->services[] = $service;

        $matcher = self::exactly(1);
        $this->chargeUpdateService->expects($matcher)
            ->method('pendingCharge')
            ->willReturnCallback(function ($c1, $p1, $t1) use ($matcher, $charge, $provider) {
                self::assertEquals($charge, $c1);
                switch ($matcher->numberOfInvocations()) {
                    case 1:
                        self::assertEquals($provider, $p1);
                        self::assertTrue($t1);
                        break;
                }
            });

        $transaction = new Transaction($charge, TransactionType::AUTHORIZATION, 10.0, $provider);
        $transaction->setStatus($authorizeResultDto->transactions[0]->status);

        $charge->method('getTransactions')
            ->willReturn(new TransactionCollection([$transaction]));

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, $authorizeResultDto);

        $result = $this->createService()
            ->authorize($charge, null, $returnUrl);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWhenServiceForProviderFoundAndProviderReturnSuccessWillReturnTrue(): void
    {
        $provider = Provider::PAYNT;
        $charge = self::createMock(CheckoutCharge::class);

        $returnUrl = 'some_url';

        $this->chargeUpdateService->expects(self::once())
            ->method('initCharge')
            ->with($charge, null, $returnUrl);

        $providerRule = new ProviderRule(PaymentOption::CARD, null, $provider);

        $this->providerRuleService->expects(self::once())
            ->method('determineRulesSequence')
            ->willReturn([$providerRule]);

        $authorizeResultDto = AuthorizeResultDto::create(
            [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::PENDING)]
        );

        $service = self::createMock(AuthorizeServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->with($charge, $provider)
            ->willReturn(true);

        $service->expects(self::once())
            ->method('authorize')
            ->with($charge)
            ->willReturn($authorizeResultDto);

        $this->services[] = $service;

        $this->chargeUpdateService->expects(self::once())
            ->method('pendingCharge')
            ->with($charge);

        $this->paymentOptionManualProviderService->expects(self::never())
            ->method('isSupported');

        $transaction = new Transaction($charge, TransactionType::AUTHORIZATION, 10.0, $provider);
        $transaction->setStatus($authorizeResultDto->transactions[0]->status);

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, $authorizeResultDto);

        $this->chargeProcessService->expects(self::once())
            ->method('process')
            ->with($charge, $authorizeResultDto, false)
            ->willReturnCallback(
                static function (CheckoutCharge|MockObject $charge) use ($transaction): void {
                    $charge->method('getTransactions')
                        ->willReturn(new TransactionCollection([$transaction]));
                }
            );

        $result = $this->createService()
            ->authorize($charge, null, $returnUrl);

        self::assertTrue($result);
    }

    private function createService(): AuthorizeService
    {
        return new AuthorizeService(
            $this->services,
            $this->providerRuleService,
            $this->chargeUpdateService,
            $this->chargeProcessService,
            $this->inMemoryStorageService,
            $this->inMemoryPropertyHelper,
            $this->paymentOptionManualProviderService,
        );
    }
}
