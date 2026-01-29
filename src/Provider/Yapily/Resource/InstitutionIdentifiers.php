<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

class InstitutionIdentifiers
{
    private function __construct(
        protected string $institutionCountryCode,
        protected ?string $institutionId = null,
    ) {
    }

    public static function create(
        string $institutionCountryCode = 'GB',
    ): self {
        return new self($institutionCountryCode);
    }

    public function getInstitutionCountryCode(): string
    {
        return $this->institutionCountryCode;
    }

    public function getInstitutionId(): ?string
    {
        return $this->institutionId;
    }
}
