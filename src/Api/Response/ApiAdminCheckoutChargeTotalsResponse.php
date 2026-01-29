<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\Admin\ApiAdminCheckoutChargeTotals;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

class ApiAdminCheckoutChargeTotalsResponse extends ApiResponse
{
    /**
     * @param array<ApiAdminCheckoutChargeTotals> $data
     */
    public function __construct(
        #[JMS\Type('array<' . ApiAdminCheckoutChargeTotals::class . '>')]
        protected readonly array $data,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($code);
    }
}
