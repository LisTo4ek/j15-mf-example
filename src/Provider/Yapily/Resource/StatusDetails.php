<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

use App\Api\Validation\ContainsValidEnumValue;
use App\Provider\Yapily\Enum\YapilyStatus;
use Symfony\Component\Validator\Constraints as Assert;

class StatusDetails
{
    #[ContainsValidEnumValue(YapilyStatus::class)]
    protected ?string $status = null;

    protected ?string $statusUpdateDate = null;

    #[Assert\Valid]
    protected ?IsoStatus $isoStatus = null;

    public function getStatus(): ?YapilyStatus
    {
        return $this->status ? YapilyStatus::from($this->status) : null;
    }

    /**
     * @throws \Exception
     */
    public function getStatusUpdateDate(): ?\DateTimeImmutable
    {
        return $this->statusUpdateDate ? new \DateTimeImmutable($this->statusUpdateDate) : null;
    }

    public function getIsoStatus(): ?IsoStatus
    {
        return $this->isoStatus;
    }
}
