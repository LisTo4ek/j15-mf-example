<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

use App\Api\Validation\ContainsValidEnumValue;
use App\Provider\Yapily\Enum\YapilyIsoStatus;
use Symfony\Component\Validator\Constraints as Assert;

class IsoStatus
{
    #[Assert\NotBlank]
    #[ContainsValidEnumValue(YapilyIsoStatus::class)]
    protected ?string $code = null;

    protected ?string $name = null;

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getIsoStatus(): ?YapilyIsoStatus
    {
        return $this->code ? YapilyIsoStatus::tryFrom($this->code) : null;
    }
}
