<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

class Phase
{
    protected ?string $phaseName = null;

    protected ?string $phaseCreatedAt = null;

    public function getPhaseName(): ?string
    {
        return $this->phaseName;
    }

    /**
     * @throws \Exception
     */
    public function getPhaseCreatedAt(): ?\DateTimeImmutable
    {
        return $this->phaseCreatedAt ? (new \DateTimeImmutable($this->phaseCreatedAt)) : null;
    }
}
