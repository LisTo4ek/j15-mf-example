<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\ApiPoints;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

class ApiPointsListResponse extends ApiListResponse
{
    /**
     * @param array<ApiPoints> $data
     */
    public function __construct(
        #[JMS\Type('array<' . ApiPoints::class . '>')]
        protected readonly array $data,
        int $limit,
        int $offset,
        int $total,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($limit, $offset, $total, $code);
    }
}
