<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Request\Resource\ApiVoucherDetails;
use App\Domain\Checkout\Dto\VoucherDetailsDto;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class VoucherDetailsDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiVoucherDetails($config);
    }

    private function fromApiVoucherDetails(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiVoucherDetails::class, VoucherDetailsDto::class);
    }
}
