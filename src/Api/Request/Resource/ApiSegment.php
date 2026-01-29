<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiSegment
{
    #[OA\Property(
        description: 'Departure at',
        type: 'string',
        format: \DATE_RFC3339,
        example: '2022-09-05T12:45:00-05:00'
    )]
    #[Assert\NotBlank]
    #[Assert\DateTime(format: \DATE_RFC3339)]
    public ?string $departureAt = null;

    #[OA\Property(description: 'Origin IATA code', example: 'JFK')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    public ?string $origin = null;

    #[OA\Property(description: 'Destination IATA code', example: 'LIS')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    public ?string $destination = null;
}
