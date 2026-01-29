<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Request\ApiPointsUpdateRequest;
use App\Domain\Points\Message\PointsUpdateMessage;
use App\Entity\Points;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class PointsUpdateMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiPointsUpdateRequest($config);
    }

    private function fromApiPointsUpdateRequest(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiPointsUpdateRequest::class, PointsUpdateMessage::class)
            ->forMember(
                'points',
                static fn (
                    ApiPointsUpdateRequest $apiRequest,
                    AutoMapperInterface $mapper,
                    array $context,
                ): Points => $context['points'] ?? null
            )
            ->forMember(
                'active',
                static fn (ApiPointsUpdateRequest $apiRequest): ?bool => $apiRequest->active
            );
    }
}
