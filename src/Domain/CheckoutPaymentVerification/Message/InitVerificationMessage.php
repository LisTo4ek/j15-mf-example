<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Message;

use App\Domain\Validation as DomainValidation;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

final class InitVerificationMessage implements MessageInterface, LockObjectMessageInterface
{
    private function __construct(
        #[DomainValidation\ContainsValidStatus(expectedStatuses: [
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::PENDING,
        ])]
        public readonly Checkout $checkout,
        #[DomainValidation\ContainsCheckoutPaymentBelongCheckout]
        #[DomainValidation\ContainsExpectedPaymentOptions(expectedPaymentOptions: [
            PaymentOption::CARD,
            PaymentOption::CARD_TERMINAL,
        ])]
        public ?CheckoutPayment $payment = null,
        public ?string $returnUrl = null,
        public ?Provider $provider = null,
    ) {
    }

    public static function create(
        Checkout $checkout,
        ?CheckoutPayment $payment = null,
        ?string $returnUrl = null,
        ?Provider $provider = null,
    ): self {
        return new self($checkout, $payment, $returnUrl, $provider);
    }

    public function getLockObject(): object
    {
        return $this->checkout;
    }
}
