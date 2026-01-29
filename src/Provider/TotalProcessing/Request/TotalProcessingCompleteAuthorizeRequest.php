<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Request;

use App\Provider\Common\Request\ProviderRequest;
use Symfony\Component\Validator\Constraints as Assert;

final class TotalProcessingCompleteAuthorizeRequest extends ProviderRequest
{
    private function __construct(
        #[Assert\NotBlank]
        protected readonly string $transactionReference
    ) {
    }

    public static function create(
        string $transactionReference
    ): self {
        return new self($transactionReference);
    }
}
