<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Request\Resource\ApiSegment;
use App\Domain\Checkout\Dto\SegmentDto;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class SegmentDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiSegment($config);
    }

    private function fromApiSegment(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiSegment::class, SegmentDto::class)
            ->forMember(
                'departureAt',
                static function (ApiSegment $apiSegment): \DateTimeImmutable {
                    return \DateTimeImmutable::createFromFormat(\DATE_RFC3339, $apiSegment->departureAt);
                }
            );
    }
}
