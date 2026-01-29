<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

final class ResponseMeta
{
    protected ?string $tracingId;

    public function getTracingId(): ?string
    {
        return $this->tracingId;
    }
}
