<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Request\ApiPointsCreateRequest;
use App\Domain\Points\Message\PointsCreateMessage;
use App\Entity\Enum\Currency;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class PointsCreateMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiPointsCreateRequest($config);
    }

    private function fromApiPointsCreateRequest(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiPointsCreateRequest::class, PointsCreateMessage::class)
            ->forMember(
                'currency',
                static fn (ApiPointsCreateRequest $apiRequest): Currency => Currency::from($apiRequest->currency)
            )
            ->forMember(
                'active',
                static fn (ApiPointsCreateRequest $apiRequest): bool => (bool) $apiRequest->active
            );
    }
}
