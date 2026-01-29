<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Exception\ApiRequestValidationException;
use App\Api\Request\Resource\ApiChargeFilter;
use App\Api\Request\Resource\ApiChargeSorting;
use App\Api\Serializer\Serializer;
use App\Domain\Charge\Dto\FilterDto;
use App\Domain\Charge\Dto\SortingDto;
use App\Domain\Report\Types\Charges\ParametersDto;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ParametersChargesDtoMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private readonly Serializer $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromArray($config);
    }

    private function fromArray(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping('array', ParametersDto::class)
            ->forMember(
                'filter',
                function (
                    array $parameters,
                    AutoMapperInterface $mapper,
                ): FilterDto {
                    try {
                        $apiChargeFilter = $this->serializer->denormalize($parameters, ApiChargeFilter::class);
                    } catch (\Throwable) {
                        throw new BadRequestHttpException(
                            'Invalid filter parameters (check types of the parameters, e.g. arrays).'
                        );
                    }

                    $constrains = $this->validator->validate($apiChargeFilter);
                    if ($constrains->count() > 0) {
                        throw new ApiRequestValidationException($constrains);
                    }

                    return $mapper->map($apiChargeFilter, FilterDto::class);
                }
            )
            ->forMember(
                'sorting',
                function (
                    array $parameters,
                    AutoMapperInterface $mapper,
                ): SortingDto {
                    $apiChargeSorting = $this->serializer->denormalize(
                        $parameters,
                        ApiChargeSorting::class,
                    );
                    $constrains = $this->validator->validate($apiChargeSorting);
                    if ($constrains->count() > 0) {
                        throw new ApiRequestValidationException($constrains);
                    }

                    return $mapper->map($apiChargeSorting, SortingDto::class);
                }
            );
    }
}
