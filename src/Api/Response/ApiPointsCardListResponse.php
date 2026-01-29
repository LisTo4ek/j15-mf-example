<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\ApiPointsCard;
use JMS\Serializer\Annotation as JMS;

class ApiPointsCardListResponse extends ApiResponse
{
    /**
     * @param array<ApiPointsCard> $data
     */
    public function __construct(
        #[JMS\Type('array<' . ApiPointsCard::class . '>')]
        #[JMS\Inline]
        protected readonly array $data,
    ) {
        parent::__construct();
    }
}
