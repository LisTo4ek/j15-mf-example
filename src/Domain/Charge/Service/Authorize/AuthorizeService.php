<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize;

use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Dto\AuthorizeResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\PaymentCard;
use App\Entity\Transaction;
use App\Service\InMemoryStorage\InMemoryPropertyHelper;
use App\Service\InMemoryStorage\InMemoryStorageService;
use Psr\Cache\CacheException;

class AuthorizeService
{
    /** @param iterable<AuthorizeServiceInterface> $services */
    public function __construct(
        private readonly iterable $services,
        private readonly ProviderRuleServiceInterface $providerRuleService,
        private readonly ChargeUpdateService $chargeUpdateService,
        private readonly ChargeProcessService $chargeProcessService,
        private readonly InMemoryStorageService $inMemoryStorageService,
        private readonly InMemoryPropertyHelper $inMemoryPropertyHelper,
        private readonly PaymentOptionManualProviderService $paymentOptionManualProviderService,
    ) {
    }

    /**
     * @throws \Throwable
     */
    public function authorize(
        CheckoutCharge $charge,
        ?Provider $customProvider,
        ?string $returnUrl,
    ): bool {
        if ($charge->getCheckoutPayment()->getPaymentCard()) {
            $this->restoreFromInMemoryCache($charge->getCheckoutPayment()->getPaymentCard());
        }

        $this->chargeUpdateService->initCharge($charge, $customProvider, $returnUrl);
        if ($customProvider) {
            return $this->authorizeByProvider($charge, $customProvider);
        }

        $providerRules = $this->providerRuleService->determineRulesSequence($charge);

        foreach ($providerRules as $providerRule) {
            $isProcessed = $this->authorizeByProvider($charge, $providerRule->getProvider());
            if ($isProcessed || $charge->isFinalStatus()) {
                return true;
            }
        }

        if ($this->paymentOptionManualProviderService->isSupported($charge->getPaymentOption())) {
            // Setup manual if we cannot process by any provider. Only of payment option is supported.
            $this->chargeUpdateService->pendingCharge($charge, Provider::MANUAL, false, true);
        }

        return false;
    }

    public function findService(CheckoutCharge $charge, Provider $provider): ?AuthorizeServiceInterface
    {
        foreach ($this->services as $service) {
            if ($service->hasSupport($charge, $provider)) {
                return $service;
            }
        }

        return null;
    }

    private function authorizeByProvider(CheckoutCharge $charge, Provider $provider): bool
    {
        $this->chargeUpdateService->pendingCharge($charge, $provider, true);

        $service = $this->findService($charge, $provider);
        if (!$service) {
            return false;
        }

        $result = $service->authorize($charge);

        return $this->processResult($charge, $result);
    }

    private function processResult(CheckoutCharge $charge, AuthorizeResultDto $result): bool
    {
        $this->chargeProcessService->process($charge, $result, false);
        $this->chargeUpdateService->updateCharge($charge, $result);

        $transaction = $this->findNotFailedTransaction($charge);

        return $transaction !== null;
    }

    private function findNotFailedTransaction(CheckoutCharge $charge): ?Transaction
    {
        foreach ($charge->getTransactions() as $transaction) {
            if (!$transaction->getStatus()->isFailed()) {
                return $transaction;
            }
        }

        return null;
    }

    /**
     * @throws CacheException
     * @throws \ReflectionException
     */
    private function restoreFromInMemoryCache(PaymentCard $paymentCard): void
    {
        $properties = $this->inMemoryPropertyHelper->getPropertiesName($paymentCard);
        foreach ($properties as $name) {
            $value = $this->inMemoryStorageService->get(
                (string) $paymentCard->getId(),
                $name,
            );

            if ($value !== null) {
                if (\method_exists($paymentCard, 'set' . \ucfirst($name))) {
                    // @phpstan-ignore-next-line
                    $paymentCard->{'set' . \ucfirst($name)}($value);
                }
            }
        }
    }
}
