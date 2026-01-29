<?php

declare(strict_types=1);

namespace App\Provider\Yapily;

use Symfony\Component\Validator\Constraints as Assert;

readonly class YapilyConfig
{
    public function __construct(
        #[Assert\NotBlank]
        public string $applicationId = '',
        #[Assert\NotBlank]
        public string $applicationSecret = '',
        #[Assert\NotBlank]
        public string $accountSortCode = '',
        #[Assert\NotBlank]
        public string $accountNumber = '',
        #[Assert\NotBlank]
        public string $accountName = '',
        #[Assert\NotBlank]
        public string $apiUrl = 'https://api.yapily.com',
    ) {
    }

    /**
     * @param array<string, mixed> $settings
     */
    public static function init(array $settings): self
    {
        $default = new self();

        return new self(
            applicationId: $settings['applicationId'] ?? $default->applicationId,
            applicationSecret: $settings['applicationSecret'] ?? $default->applicationSecret,
            accountSortCode: $settings['accountSortCode'] ?? $default->accountSortCode,
            accountNumber: $settings['accountNumber'] ?? $default->accountNumber,
            accountName: $settings['accountName'] ?? $default->accountName,
            apiUrl: $settings['apiUrl'] ?? $default->apiUrl,
        );
    }
}
