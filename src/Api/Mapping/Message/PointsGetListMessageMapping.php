<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Request\ApiPointsListRequest;
use App\Domain\Points\Message\PointsGetListMessage;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use Symfony\Component\Serializer\NameConverter\CamelCaseToSnakeCaseNameConverter;

final class PointsGetListMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiPointsListRequest($config);
    }

    public function fromApiPointsListRequest(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiPointsListRequest::class, PointsGetListMessage::class)
            ->forMember(
                'sortBy',
                function (ApiPointsListRequest $apiRequest): string {
                    $converter = new CamelCaseToSnakeCaseNameConverter();

                    return \in_array(
                        $apiRequest->getSortBy(),
                        $this->getSortFields(),
                        true
                    )
                        ? $converter->denormalize($apiRequest->getSortBy())
                        : 'type';
                }
            );
    }

    /**
     * @return array<string>
     */
    protected function getSortFields(): array
    {
        return ['type', 'min_amount', 'rate', 'currency'];
    }
}
