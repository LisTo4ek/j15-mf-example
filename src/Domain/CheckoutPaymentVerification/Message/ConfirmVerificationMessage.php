<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Message;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\Validation as DomainValidation;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

final class ConfirmVerificationMessage implements MessageInterface, LockObjectMessageInterface
{
    private function __construct(
        #[DomainValidation\ContainsValidStatus(expectedStatuses: [
            CheckoutChargeStatus::AUTHORIZED,
            CheckoutChargeStatus::OK,
            CheckoutChargeStatus::AUTO_CAPTURED,
        ])]
        #[DomainValidation\ContainsValidType(expectedTypes: [
            CheckoutChargeType::VERIFICATION,
        ])]
        public readonly CheckoutCharge $charge,
        public readonly PaymentVerificationContentDto $contentDto,
        public float $amount = 0.0
    ) {
    }

    public static function create(
        CheckoutCharge $charge,
        PaymentVerificationContentDto $contentDto,
        float $amount
    ): self {
        return new self($charge, $contentDto, $amount);
    }

    public function getLockObject(): object
    {
        return $this->charge->getCheckout();
    }
}
