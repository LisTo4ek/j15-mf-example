<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Request;

use App\Service\Provider\Request\ProviderRequestHeadersInterface;
use App\Service\Provider\Request\ProviderRequestInterface;
use JMS\Serializer\Annotation as JMS;

abstract readonly class AffirmRequest implements ProviderRequestInterface, ProviderRequestHeadersInterface
{
    protected function __construct(
        #[JMS\Exclude]
        private string $publicApiKey,
        #[JMS\Exclude]
        private string $privateApiKey,
    ) {
    }

    public function getHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . \base64_encode($this->publicApiKey . ':' . $this->privateApiKey),
        ];
    }
}
