<?php

declare(strict_types=1);

namespace App\Provider\ArcPayments\Request;

use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Request\Resource\PaymentCard;
use App\Provider\Common\Request\ProviderRequest;
use Symfony\Component\Validator\Constraints as Assert;

class ArcPaymentsPurchaseRequest extends ProviderRequest
{
    /**
     * @param array<AmexPassengerDto>|null $passenger
     */
    private function __construct(
        protected readonly string $orderId,
        protected readonly string $transactionId,
        protected readonly ?string $transactionReference,
        protected readonly string $correlationId,
        protected readonly string $currency,
        protected readonly float $amount,
        #[Assert\Valid]
        protected readonly PaymentCard $card,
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
        ?string $transactionReference,
        string $currency,
        float $amount,
        PaymentCard $card,
        ?string $bookingReference = null,
        ?string $travelAgentCode = null,
        ?string $travelAgentName = null,
        ?string $documentType = null,
        ?array $passenger = null,
    ): self {
        return new self(
            $orderId,
            $transactionId,
            $transactionReference,
            $transactionId,
            $currency,
            $amount,
            $card,
            $bookingReference,
            $travelAgentCode,
            $travelAgentName,
            $documentType,
            $passenger,
        );
    }
}
