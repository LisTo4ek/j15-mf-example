<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use App\Api\OpenApi\Property\OACurrency;
use App\Api\OpenApi\Property\OAPointsType;
use App\Entity\Enum\Currency;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;

readonly class ApiPoints
{
    /**
     * @param array<ApiPointsCard> $cardTypes
     */
    public function __construct(
        #[OAPointsType]
        public string $type,
        #[OA\Property(description: 'Minimal amount of points')]
        public int $minAmount,
        #[OA\Property(description: 'Maximal amount of points')]
        public int $maxAmount,
        #[OA\Property(description: 'Rate of exchange', example: 0.01)]
        public float $rate,
        #[OACurrency]
        #[JMS\Type('enum')]
        public Currency $currency,
        #[OA\Property(description: 'Points card types')]
        #[JMS\Type('array<' . ApiPointsCard::class . '>')]
        public array $cardTypes,
        public bool $active,
        #[OA\Property(description: 'Points last update date')]
        public \DateTimeImmutable $updatedAt,
    ) {
    }
}
