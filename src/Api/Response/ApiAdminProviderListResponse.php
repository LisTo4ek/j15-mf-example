<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\Admin\ApiAdminProvider;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

class ApiAdminProviderListResponse extends ApiResponse
{
    /**
     * @param array<ApiAdminProvider> $data
     */
    public function __construct(
        #[JMS\Type('array<' . ApiAdminProvider::class . '>')]
        protected readonly array $data,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($code);
    }
}
