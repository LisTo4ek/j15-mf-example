<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Dto;

final readonly class AffirmErrorDto
{
    public function __construct(
        public string $message,
        public bool $failed,
        public bool $notFound,
    ) {
    }
}
