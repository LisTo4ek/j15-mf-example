<?php

declare(strict_types=1);

namespace App\Service\Log\Dto;

class LogMessage
{
    /**
     * @param array<string, mixed> $headers
     */
    public function __construct(
        public readonly array $headers,
        public readonly string $body,
    ) {
    }

    /**
     * @param array<string, mixed> $headers
     */
    public function withHeaders(array $headers): self
    {
        return new self($headers, $this->body);
    }

    public function withBody(string $body): self
    {
        return new self($this->headers, $body);
    }
}
