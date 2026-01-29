<?php

declare(strict_types=1);

namespace App\Service\Http\Response;

/**
 * @deprecated
 */
abstract class HttpResponse
{
    private ?string $raw = null;

    public function getRaw(): ?string
    {
        return $this->raw;
    }

    public function setRaw(string $raw): void
    {
        $this->raw = $raw;
    }

    abstract public static function getErrorResponseClassName(): string;
}
