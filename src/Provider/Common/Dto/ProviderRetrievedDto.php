<?php

declare(strict_types=1);

namespace App\Provider\Common\Dto;

use App\Provider\Common\ProviderProcessingStatus;

final readonly class ProviderRetrievedDto
{
    private function __construct(
        public ProviderProcessingStatus $status,
        public string $providerRefId,
    ) {
    }

    public static function create(
        ProviderProcessingStatus $status,
        string $providerRefId,
    ): self {
        return new self($status, $providerRefId);
    }
}
