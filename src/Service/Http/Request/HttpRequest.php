<?php

declare(strict_types=1);

namespace App\Service\Http\Request;

use JMS\Serializer\Annotation as JMS;

/**
 * @deprecated
 */
abstract class HttpRequest
{
    protected function __construct(
        #[JMS\Exclude]
        public readonly string $url,
        #[JMS\Exclude]
        public readonly string $method,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function getHeaders(): array
    {
        return [];
    }
}
