<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Dto;

use App\Domain\Common\Dto\ResultStatus;

final readonly class ProviderNotificationResultDto
{
    private function __construct(
        public ResultStatus $status,
        public ?string $redirectUrl
    ) {
    }

    public static function create(
        ResultStatus $status,
        ?string $redirectUrl = null
    ): self {
        return new self($status, $redirectUrl);
    }
}
