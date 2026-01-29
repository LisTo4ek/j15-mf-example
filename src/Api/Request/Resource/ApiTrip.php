<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class ApiTrip
{
    /** @var array<ApiSegment>|null */
    #[JMS\Type('array<' . ApiSegment::class . '>')]
    #[Assert\Valid]
    public ?array $segments = null;
}
