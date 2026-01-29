<?php

declare(strict_types=1);

namespace App\Provider\Affirm;

use App\Provider\ProviderConfig;
use Symfony\Component\Validator\Constraints as Assert;

final class AffirmConfig extends ProviderConfig
{
    public function __construct(
        #[Assert\NotBlank]
        public string $publicApiKey = '',
        #[Assert\NotBlank]
        public string $privateApiKey = '',
        #[Assert\NotBlank]
        public string $productKey = '',
        public bool $testMode = true,
        public string $apiVersion = 'v1',
    ) {
    }

    /**
     * @param array<string, mixed> $settings
     */
    public static function init(array $settings): self
    {
        $default = new self();

        return new self(
            publicApiKey: $settings['publicKey'] ?? $default->publicApiKey,
            privateApiKey: $settings['privateKey'] ?? $default->privateApiKey,
            productKey: $settings['productKey'] ?? $default->productKey,
            testMode: $settings['testMode'] ?? $default->testMode,
            apiVersion: $settings['apiVersion'] ?? $default->apiVersion,
        );
    }
}
