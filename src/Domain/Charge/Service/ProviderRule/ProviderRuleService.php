<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\ProviderRule;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use App\Repository\ProviderRule\ProviderRuleRepository;
use App\Repository\ProviderRule\Query\ProviderRuleDoctrineMutator;

final readonly class ProviderRuleService implements ProviderRuleServiceInterface
{
    public function __construct(
        private ProviderRuleRepository $repository,
    ) {
    }

    /**
     * @return array<ProviderRule>
     */
    public function determineRulesSequence(CheckoutCharge $charge): array
    {
        $mutator = $this->buildMutator(
            $charge->getCheckoutPayment(),
            $charge->getType(),
            $charge->getProvider(),
        );

        return $this->repository->fetch($mutator);
    }

    public function bestRule(
        CheckoutPayment $payment,
        CheckoutChargeType $type,
        ?Provider $provider = null,
    ): ?ProviderRule {
        $mutator = $this->buildMutator($payment, $type, $provider)
            ->limit(1);

        try {
            return $this->repository->fetchOne($mutator);
        } catch (\Throwable) {
            return null;
        }
    }

    public function isAvailable(Checkout $checkout, PaymentOption $paymentOption): bool
    {
        $mutator = $this->repository->buildMutator()
            ->withPaymentOption($paymentOption)
            ->withPaymentCurrency($checkout->getCurrency())
            ->withCheckoutFlowType($checkout->getFlowType())
            ->withAmount($checkout->getAmount())
            ->withIsRevenue($checkout->isRevenue())
            ->onlyActive()
            ->limit(1);

        try {
            return $this->repository->fetchOne($mutator) !== null;
        } catch (\Throwable) {
            return false;
        }
    }

    private function buildMutator(
        CheckoutPayment $payment,
        CheckoutChargeType $type,
        ?Provider $provider = null,
    ): ProviderRuleDoctrineMutator {
        $cardBrand = $payment->getPaymentCard()?->getBrand();
        $checkout = $payment->getCheckout();
        $paymentOption = $payment->getPaymentOption();

        if ($paymentOption->isCardToken()) {
            $paymentOption = PaymentOption::CARD;
        } elseif ($paymentOption->isCardTokenTerminal()) {
            $paymentOption = PaymentOption::CARD_TERMINAL;
        }

        $mutator = $this->repository->buildMutator()
            ->withPaymentOption($paymentOption)
            ->withPaymentCurrency($payment->getCurrency())
            ->withCardBrand($cardBrand)
            ->withCheckoutFlowType($checkout->getFlowType())
            ->withIsRevenue($checkout->isRevenue())
            ->withAmount($payment->getAmount())
            ->withChargeType($type)
            ->onlyActive()
            ->orderBy('priority', true);

        // If Charge has provider explicitly set, we should use only it.
        if ($provider) {
            $mutator = $mutator->withProvider($provider);
        }

        return $mutator;
    }
}
