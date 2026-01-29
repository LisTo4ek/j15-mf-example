<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use OpenApi\Attributes as OA;

readonly class ApiPointsCard
{
    public function __construct(
        #[OA\Property(description: 'Points card id')]
        public int $id,
        #[OA\Property(description: 'Points type')]
        public string $pointsType,
        #[OA\Property(description: 'Points card title')]
        public string $title,
        #[OA\Property(description: 'Points card last update date')]
        public \DateTimeImmutable $updatedAt,
    ) {
    }
}
