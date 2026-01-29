<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Response\ApiAdminProviderListResponse;
use App\Api\Response\ApiResponse;
use App\Api\Response\Resource\Admin\ApiAdminProvider;
use App\Entity\Enum\Provider;
use AutoMapperPlus\AutoMapperInterface;

final readonly class ProviderManager
{
    public function __construct(
        private AutoMapperInterface $autoMapper,
    ) {
    }

    public function getList(): ApiResponse
    {
        return new ApiAdminProviderListResponse(
            $this->autoMapper->mapMultiple(
                Provider::cases(),
                ApiAdminProvider::class
            )
        );
    }
}
