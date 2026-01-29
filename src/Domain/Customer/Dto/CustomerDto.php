<?php

declare(strict_types=1);

namespace App\Domain\Customer\Dto;

final readonly class CustomerDto
{
    public function __construct(
        public string $externalId,
    ) {
    }
}
