<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Message;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\Validation as DomainValidation;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

final readonly class AuthoriseVerificationMessage implements MessageInterface, LockObjectMessageInterface
{
    public function __construct(
        #[DomainValidation\ContainsValidStatus(expectedStatuses: [
            CheckoutStatus::INITIALIZED,
            CheckoutStatus::PENDING,
        ])]
        #[DomainValidation\ContainsExpectedPaymentOptions(expectedPaymentOptions: [
            PaymentOption::CARD,
            PaymentOption::CARD_TERMINAL,
        ])]
        public CheckoutPayment $payment,
        public PaymentVerificationContentDto $contentDto,
        public ?Provider $provider = null,
    ) {
    }

    public function getLockObject(): object
    {
        return $this->payment->getCheckout();
    }
}
