<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Request;

use App\Provider\Common\Request\ProviderRequest;
use App\Provider\TotalProcessing\Request\Resource\CustomerBrowser;
use App\Provider\TotalProcessing\Request\Resource\PaymentCard;
use Symfony\Component\Validator\Constraints as Assert;

final class TotalProcessingAuthorizeRequest extends ProviderRequest
{
    private function __construct(
        #[Assert\NotBlank]
        protected readonly string $transactionId,
        #[Assert\NotBlank]
        protected readonly string $amount,
        #[Assert\NotBlank]
        protected readonly string $currency,
        #[Assert\Valid]
        protected readonly PaymentCard $card,
        protected readonly ?string $clientIp,
        protected readonly ?string $notifyUrl,
        protected readonly ?string $returnUrl,
        protected readonly ?string $challengeIndicator,
        protected readonly ?CustomerBrowser $customerBrowser,
    ) {
    }

    public static function create(
        string $transactionId,
        float $amount,
        string $currency,
        PaymentCard $card,
        ?string $clientIp = null,
        ?string $notificationUrl = null,
        ?string $returnUrl = null,
        ?string $challengeIndicator = '01',
        ?CustomerBrowser $customerBrowser = null
    ): self {
        return new self(
            $transactionId,
            \number_format($amount, 2, '.', ''),
            $currency,
            $card,
            $clientIp,
            $notificationUrl,
            $returnUrl,
            $challengeIndicator,
            $customerBrowser
        );
    }
}
