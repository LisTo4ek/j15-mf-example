<?php

declare(strict_types=1);

namespace App\Service\Log\Dto;

final class LogResponse extends LogMessage
{
    /**
     * @param array<string, mixed> $headers
     */
    public function __construct(
        public LogRequest $logRequest,
        public readonly int $status,
        array $headers,
        string $body,
    ) {
        parent::__construct($headers, $body);
    }

    public function withStatus(int $status): self
    {
        return new self($this->logRequest, $status, $this->headers, $this->body);
    }

    /**
     * @param array<string, mixed> $headers
     */
    public function withHeaders(array $headers): self
    {
        return new self($this->logRequest, $this->status, $headers, $this->body);
    }

    public function withBody(string $body): self
    {
        return new self($this->logRequest, $this->status, $this->headers, $body);
    }
}
