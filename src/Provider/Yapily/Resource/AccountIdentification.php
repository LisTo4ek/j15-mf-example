<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

final readonly class AccountIdentification
{
    public const TYPE_SORT_CODE = 'SORT_CODE';
    public const TYPE_ACCOUNT_NUMBER = 'ACCOUNT_NUMBER';

    public function __construct(
        public string $identification,
        public string $type,
    ) {
    }

    public static function create(
        string $identification,
        string $type,
    ): self {
        return new self($identification, $type);
    }
}
