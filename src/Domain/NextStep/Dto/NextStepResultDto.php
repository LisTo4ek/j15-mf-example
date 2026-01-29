<?php

declare(strict_types=1);

namespace App\Domain\NextStep\Dto;

use App\Domain\Common\Dto\ResultStatus;

final readonly class NextStepResultDto
{
    private function __construct(
        public ResultStatus $resultStatus,
        public ?string $method,
        public ?string $redirectUrl,
        public ?string $content,
        public ?string $status
    ) {
    }

    public static function create(
        ResultStatus $resultStatus,
        ?string $method = null,
        ?string $redirectUrl = null,
        ?string $content = null,
        ?string $status = null
    ): self {
        return new self($resultStatus, $method, $redirectUrl, $content, $status);
    }
}
