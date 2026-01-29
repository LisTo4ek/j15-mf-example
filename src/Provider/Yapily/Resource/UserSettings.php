<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

final readonly class UserSettings
{
    private function __construct(
        public string $language,
        public string $location,
    ) {
    }

    public static function create(
        string $language = 'EN',
        string $location = 'GB',
    ): self {
        return new self($language, $location);
    }
}
