<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Request\ApiCheckoutUpdateRequest;
use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class CheckoutUpdateMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiCheckoutUpdateRequest($config);
    }

    private function fromApiCheckoutUpdateRequest(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiCheckoutUpdateRequest::class, CheckoutUpdateMessage::class)
            ->forMember(
                'trip',
                Operation::mapTo(TripDto::class)
            )
            ->forMember(
                'billingContact',
                Operation::mapTo(ContactDto::class)
            )
            ->forMember(
                'billingAddress',
                Operation::mapTo(AddressDto::class)
            )
            ->forMember(
                'items',
                static function (ApiCheckoutUpdateRequest $request, AutoMapperInterface $mapper): ?array {
                    return $request->items !== null
                        ? $mapper->mapMultiple($request->items, CheckoutItemDto::class)
                        : null;
                }
            )
            ->forMember(
                'payments',
                static function (ApiCheckoutUpdateRequest $request, AutoMapperInterface $mapper): ?array {
                    return $request->payments !== null
                        ? $mapper->mapMultiple($request->payments, CheckoutPaymentDto::class)
                        : null;
                }
            );
    }
}
