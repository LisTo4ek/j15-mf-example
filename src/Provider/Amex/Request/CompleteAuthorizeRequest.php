<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Request\Resource\CustomerBrowser;
use App\Provider\Amex\Request\Resource\PaymentCard;
use Symfony\Component\Validator\Constraints as Assert;

final class CompleteAuthorizeRequest extends AmexRequest
{
    /**
     * @param array<AmexPassengerDto>|null $passenger
     */
    private function __construct(
        public readonly string $orderId,
        public readonly string $transactionId,
        public readonly string $correlationId,
        public readonly string $currency,
        public readonly float $amount,
        #[Assert\Valid]
        public readonly PaymentCard $card,
        public readonly ?CustomerBrowser $customerBrowser,
        public readonly ?string $transactionReference,
        protected readonly ?string $bookingReference,
        protected readonly ?string $travelAgentCode,
        protected readonly ?string $travelAgentName,
        protected readonly ?string $documentType,
        protected readonly ?array $passenger,
    ) {
    }

    /**
     * @param array<AmexPassengerDto>|null $passenger
     */
    public static function create(
        string $orderId,
        string $transactionId,
        string $currency,
        float $amount,
        PaymentCard $card,
        ?CustomerBrowser $customerBrowser,
        ?string $transactionReference = null,
        ?string $bookingReference = null,
        ?string $travelAgentCode = null,
        ?string $travelAgentName = null,
        ?string $documentType = null,
        ?array $passenger = null,
    ): self {
        return new self(
            $orderId,
            $transactionId,
            $transactionId,
            $currency,
            $amount,
            $card,
            $customerBrowser,
            $transactionReference,
            $bookingReference,
            $travelAgentCode,
            $travelAgentName,
            $documentType,
            $passenger,
        );
    }
}
