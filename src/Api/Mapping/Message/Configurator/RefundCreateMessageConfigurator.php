<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message\Configurator;

use App\Api\Request\ApiAdminRefundCreateRequest;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use AutoMapperPlus\Configuration\MappingInterface;
use Symfony\Component\Uid\Uuid;

final class RefundCreateMessageConfigurator
{
    public MappingInterface $mapping;

    public function __construct(
        protected readonly CheckoutRepository $checkoutRepository,
        private readonly CheckoutChargeRepository $chargeRepository,
    ) {
    }

    public function create(MappingInterface $mapping): self
    {
        $this->mapping = $mapping;

        return $this;
    }

    public function configureCheckout(): self
    {
        $this->mapping->forMember(
            'checkout',
            function (ApiAdminRefundCreateRequest $apiRequest): ?Checkout {
                return $apiRequest->checkoutId ? $this->checkoutRepository->find($apiRequest->checkoutId) : null;
            }
        );

        return $this;
    }

    public function configureCharge(): self
    {
        $this->mapping->forMember(
            'charge',
            function (ApiAdminRefundCreateRequest $apiRequest): ?CheckoutCharge {
                /** @var string $checkoutId */
                $checkoutId = $apiRequest->checkoutId;
                /** @var string $provider */
                $provider = $apiRequest->provider;
                $charge = null;

                if ($apiRequest->chargeId) {
                    $charge = $this->chargeRepository->find($apiRequest->chargeId);
                }

                return $charge ?? $this->findChargeInCheckout($checkoutId, $provider);
            }
        );

        return $this;
    }

    public function configureAmount(): self
    {
        $this->mapping->forMember(
            'amount',
            static function (ApiAdminRefundCreateRequest $apiRequest): ?float {
                return $apiRequest->amount ? \round($apiRequest->amount / 100, 2) : null;
            }
        );

        return $this;
    }

    public function configureProvider(): self
    {
        $this->mapping->forMember(
            'provider',
            static function (ApiAdminRefundCreateRequest $apiRequest): ?Provider {
                return $apiRequest->provider ? Provider::from($apiRequest->provider) : null;
            }
        );

        return $this;
    }

    public function configureIdempotencyKey(): self
    {
        $this->mapping->forMember(
            'idempotencyKey',
            static function (ApiAdminRefundCreateRequest $request): ?Uuid {
                return $request->idempotencyKey ? Uuid::fromString($request->idempotencyKey) : null;
            }
        );

        return $this;
    }

    private function findChargeInCheckout(string $checkoutId, string $provider): ?CheckoutCharge
    {
        /** @var Checkout $checkout */
        $checkout = $this->checkoutRepository->find($checkoutId);

        foreach ($checkout->getCharges() as $checkoutCharge) {
            if ($checkoutCharge->getProvider() === Provider::tryFrom($provider)) {
                return $checkoutCharge;
            }
        }

        return null;
    }
}
