<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Request\ApiCheckoutCreateRequest;
use App\Domain\Checkout\Dto\CheckoutCreateDto;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class CheckoutCreateDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiCheckoutCreateRequest($config);
    }

    private function fromApiCheckoutCreateRequest(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiCheckoutCreateRequest::class, CheckoutCreateDto::class)
            ->forMember(
                'flowType',
                static fn (ApiCheckoutCreateRequest $request): ?CheckoutFlowType => $request->flowType
                    ? CheckoutFlowType::from($request->flowType)
                    : null
            )
            ->forMember(
                'currency',
                static fn (ApiCheckoutCreateRequest $apiRequest) => Currency::from($apiRequest->currency ?? '')
            )
            ->forMember(
                'amount',
                static fn (ApiCheckoutCreateRequest $apiRequest) => ApiMoneyMapper::fromApiMoney(
                    $apiRequest->amount ?? 0
                )
            );
    }
}
