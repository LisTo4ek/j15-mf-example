<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use JMS\Serializer\Annotation as JMS;

readonly class ApiAdminTrip
{
    /**
     * @param array<ApiAdminSegment> $segments
     */
    public function __construct(
        #[JMS\Type('array<' . ApiAdminSegment::class . '>')]
        public array $segments,
    ) {
    }
}
