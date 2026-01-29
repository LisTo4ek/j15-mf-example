<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Request\ApiCheckoutCreateRequest;
use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CheckoutCreateDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Checkout\Message\CheckoutCreateMessage;
use App\Domain\Customer\Dto\CustomerDto;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;
use Symfony\Component\Uid\Uuid;

final class CheckoutCreateMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiCheckoutCreateRequest($config);
    }

    private function fromApiCheckoutCreateRequest(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(
            ApiCheckoutCreateRequest::class,
            CheckoutCreateMessage::class
        )
            ->forMember(
                'checkout',
                static function (
                    ApiCheckoutCreateRequest $apiRequest,
                    AutoMapperInterface $mapper,
                ): CheckoutCreateDto {
                    return $mapper->map($apiRequest, CheckoutCreateDto::class);
                }
            )
            ->forMember(
                'customer',
                Operation::mapTo(CustomerDto::class)
            )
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
                static function (ApiCheckoutCreateRequest $request, AutoMapperInterface $mapper): array {
                    return $request->items ? $mapper->mapMultiple($request->items, CheckoutItemDto::class) : [];
                }
            )
            ->forMember(
                'idempotencyKey',
                static function (ApiCheckoutCreateRequest $request): ?Uuid {
                    return $request->idempotencyKey ? Uuid::fromString($request->idempotencyKey) : null;
                }
            );
    }
}
