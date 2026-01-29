<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

use JMS\Serializer\Annotation as JMS;

final readonly class Payee
{
    /**
     * @param array<AccountIdentification> $accountIdentifications
     */
    private function __construct(
        public string $name,
        #[JMS\Type('array<' . AccountIdentification::class . '>')]
        public array $accountIdentifications,
    ) {
    }

    public static function create(
        string $name,
        string $accountNumber,
        string $sortCode,
    ): self {
        return new self(
            name: $name,
            accountIdentifications: [
                AccountIdentification::create(
                    identification: $accountNumber,
                    type: 'ACCOUNT_NUMBER'
                ),
                AccountIdentification::create(
                    identification: $sortCode,
                    type: 'SORT_CODE'
                ),
            ]
        );
    }
}
