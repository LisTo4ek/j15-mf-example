<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Request\ApiAdminCheckoutVerifyRequest;
use App\Domain\CheckoutPaymentVerification\Message\InitVerificationMessage;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CheckoutInitVerificationMessageMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiAdminCheckoutVerifyRequest::class, InitVerificationMessage::class)
            ->forMember(
                'payment',
                fn (ApiAdminCheckoutVerifyRequest $apiRequest): ?CheckoutPayment => $apiRequest->paymentId
                    ? $this->em->find(CheckoutPayment::class, $apiRequest->paymentId)
                    : null
            )
            ->forMember(
                'provider',
                static fn (ApiAdminCheckoutVerifyRequest $apiRequest): ?Provider => $apiRequest->provider
                    ? Provider::from($apiRequest->provider)
                    : null
            );
    }
}
