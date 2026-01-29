<?php

declare(strict_types=1);

namespace App\Service\Log\Dto;

final class LogRequest extends LogMessage
{
    /**
     * @param array<string, mixed> $headers
     */
    public function __construct(
        public readonly string $method,
        public readonly string $url,
        array $headers,
        string $body,
    ) {
        parent::__construct($headers, $body);
    }

    public function withMethod(string $method): self
    {
        return new self($method, $this->url, $this->headers, $this->body);
    }

    public function withUrl(string $url): self
    {
        return new self($this->method, $url, $this->headers, $this->body);
    }

    /**
     * @param array<string, mixed> $headers
     */
    public function withHeaders(array $headers): self
    {
        return new self($this->method, $this->url, $headers, $this->body);
    }

    public function withBody(string $body): self
    {
        return new self($this->method, $this->url, $this->headers, $body);
    }
}
