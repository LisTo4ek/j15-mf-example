<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\Admin\ApiAdminCheckoutCharge;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

class ApiAdminCheckoutChargeResponse extends ApiResponse
{
    public function __construct(
        #[JMS\Inline]
        protected readonly ApiAdminCheckoutCharge $data,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($code);
    }
}
