<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Stripe\Request\Resource\StripeMandateData;
use App\Provider\Stripe\Request\Resource\StripePaymentCard;
use Symfony\Component\Validator\Constraints as Assert;

final class StripePaymentRequest extends ProviderRequest
{
    private function __construct(
        protected readonly string $merchantTransactionId,
        #[Assert\NotBlank]
        protected readonly float $amount,
        #[Assert\NotBlank]
        protected readonly string $currency,
        protected readonly ?string $paymentMethod,
        protected readonly ?string $source,
        protected readonly bool $confirm,
        protected readonly string $returnUrl,
        protected readonly bool $offSession,
        protected readonly bool $requestThreeDSecure,
        protected readonly ?StripePaymentCard $card,
        protected readonly ?StripeMandateData $mandateData,
        protected readonly ?string $statementDescriptorSuffix,
    ) {
    }

    public static function create(
        string $transactionId,
        float $amount,
        string $currency,
        ?string $paymentMethod = null,
        ?string $source = null,
        bool $confirm = true,
        string $returnUrl = '',
        bool $offSession = false,
        bool $requestThreeDSecure = false,
        ?StripePaymentCard $card = null,
        ?StripeMandateData $mandateData = null,
        ?string $statementDescriptorSuffix = null,
    ): self {
        return new self(
            $transactionId,
            $amount,
            $currency,
            $paymentMethod,
            $source,
            $confirm,
            $returnUrl,
            $offSession,
            $requestThreeDSecure,
            $card,
            $mandateData,
            $statementDescriptorSuffix
        );
    }
}
