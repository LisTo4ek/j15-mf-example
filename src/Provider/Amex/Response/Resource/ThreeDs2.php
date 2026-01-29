<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

final class ThreeDs2
{
    protected string $directoryServerId = '';

    protected bool $methodCompleted = false;

    protected string $methodSupported = '';

    protected string $protocolVersion = '';

    protected string $requestorId = '';

    protected string $requestorName = '';

    public function getDirectoryServerId(): string
    {
        return $this->directoryServerId;
    }

    public function isMethodCompleted(): bool
    {
        return $this->methodCompleted;
    }

    public function getMethodSupported(): string
    {
        return $this->methodSupported;
    }

    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }

    public function getRequestorId(): string
    {
        return $this->requestorId;
    }

    public function getRequestorName(): string
    {
        return $this->requestorName;
    }
}
