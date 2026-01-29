<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

final class ThreeDSecure
{
    protected ?string $eci = null;

    protected ?string $dsTransactionId = null;

    protected ?string $challengeMandatedIndicator = null;

    protected ?string $acsTransactionId = null;

    protected ?string $authType = null;

    protected ?string $flow = null;

    public function getEci(): ?string
    {
        return $this->eci;
    }

    public function getDsTransactionId(): ?string
    {
        return $this->dsTransactionId;
    }

    public function getChallengeMandatedIndicator(): ?string
    {
        return $this->challengeMandatedIndicator;
    }

    public function getAcsTransactionId(): ?string
    {
        return $this->acsTransactionId;
    }

    public function getAuthType(): ?string
    {
        return $this->authType;
    }

    public function getFlow(): ?string
    {
        return $this->flow;
    }
}
