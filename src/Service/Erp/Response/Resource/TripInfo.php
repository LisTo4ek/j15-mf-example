<?php

declare(strict_types=1);

namespace App\Service\Erp\Response\Resource;

use App\Api\Validation\ContainsValidEnumValue;
use App\Entity\Enum\TripStatus;
use Symfony\Component\Validator\Constraints as Assert;

class TripInfo
{
    public function __construct(
        #[Assert\NotBlank]
        protected ?string $uid = null,
        #[Assert\NotBlank]
        #[ContainsValidEnumValue(enumClass: TripStatus::class)]
        protected ?string $status = null,
    ) {
    }

    public function getUid(): string
    {
        return $this->uid ?? '';
    }

    public function getStatus(): string
    {
        return $this->status ?? '';
    }
}
