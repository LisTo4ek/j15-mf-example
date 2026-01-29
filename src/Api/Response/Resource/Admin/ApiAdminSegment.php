<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use OpenApi\Attributes as OA;

readonly class ApiAdminSegment
{
    public function __construct(
        #[OA\Property(description: 'Departure at', type: 'string', format: 'date')]
        public \DateTimeImmutable $departureAt,
        #[OA\Property(description: 'Origin IATA code', example: 'JFK')]
        public string $origin,
        #[OA\Property(description: 'Destination IATA code', example: 'LIS')]
        public string $destination,
    ) {
    }
}
