<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CardValidation;

use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Checkout\Builder\CheckoutChargeFactory;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;

class CardValidationInitService
{
    public function __construct(
        private readonly ProviderRuleServiceInterface $providerRuleService,
    ) {
    }

    public function init(CheckoutPayment $payment, ?Provider $provider = null): void
    {
        if (!$payment->getPaymentOption()->anyCard()) {
            // We don't have any card. So skip card validation.
            return;
        }

        if (!$provider) {
            $providerRule = $this->providerRuleService->bestRule($payment, CheckoutChargeType::PAYMENT);
            if ($providerRule) {
                // We have general rule for payment. So skip card validation.
                return;
            }

            $providerRule = $this->providerRuleService->bestRule($payment, CheckoutChargeType::CARD_VALIDATION);
            if (!$providerRule) {
                // We don't have any rules for card validation. So skip it.
                return;
            }

            $provider = $providerRule->getProvider();
        }

        $amount = CardValidationAmountGenerator::generate();

        CheckoutChargeFactory::create(
            $payment,
            $amount,
            $provider,
            CheckoutChargeType::CARD_VALIDATION
        );

        $payment->setCardValidation(CardValidationStatus::PENDING);
    }
}
