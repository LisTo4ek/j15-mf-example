<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Request;

use App\Provider\Common\Request\ProviderRequest;
use Symfony\Component\Validator\Constraints as Assert;

final class TotalProcessingCaptureRequest extends ProviderRequest
{
    private function __construct(
        #[Assert\NotBlank]
        protected readonly string $transactionReference,
        protected readonly float $amount,
        protected readonly string $currency
    ) {
    }

    public static function create(
        string $transactionReference,
        float $amount,
        string $currency
    ): self {
        return new self($transactionReference, $amount, $currency);
    }
}
