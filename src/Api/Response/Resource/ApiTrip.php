<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use JMS\Serializer\Annotation as JMS;

readonly class ApiTrip
{
    /**
     * @param array<ApiSegment> $segments
     */
    public function __construct(
        #[JMS\Type('array<' . ApiSegment::class . '>')]
        public array $segments,
    ) {
    }
}
