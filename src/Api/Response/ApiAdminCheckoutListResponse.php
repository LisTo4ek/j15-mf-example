<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\Admin\ApiAdminCheckout;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

class ApiAdminCheckoutListResponse extends ApiListResponse
{
    /**
     * @param array<ApiAdminCheckout> $data
     */
    public function __construct(
        #[JMS\Type('array<' . ApiAdminCheckout::class . '>')]
        protected readonly array $data,
        int $limit,
        int $offset,
        int $total,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($limit, $offset, $total, $code);
    }
}
