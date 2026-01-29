<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Request;

use App\Service\Provider\Request\ProviderRequestHeadersInterface;
use App\Service\Provider\Request\ProviderRequestInterface;
use JMS\Serializer\Annotation as JMS;

abstract class YapilyRequest implements ProviderRequestInterface, ProviderRequestHeadersInterface
{
    protected function __construct(
        #[JMS\Exclude]
        protected readonly string $applicationId,
        #[JMS\Exclude]
        protected readonly string $applicationSecret,
    ) {
    }

    public function getHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . \base64_encode($this->applicationId . ':' . $this->applicationSecret),
        ];
    }
}
