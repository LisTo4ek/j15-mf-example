<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Message\AuthoriseVerificationMessage;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use Doctrine\ORM\EntityManagerInterface;

final readonly class AuthoriseVerificationMessageMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(PaymentVerificationContentDto::class, AuthoriseVerificationMessage::class)
            ->forMember(
                'payment',
                fn (PaymentVerificationContentDto $dto): CheckoutPayment => $this->em->find(
                    CheckoutPayment::class,
                    $dto->paymentId
                )
            )
            ->forMember(
                'provider',
                static fn (PaymentVerificationContentDto $dto): ?Provider => $dto->provider
                    ? Provider::from($dto->provider)
                    : null
            )
            ->forMember(
                'contentDto',
                static fn (PaymentVerificationContentDto $dto): PaymentVerificationContentDto => $dto
            );
    }
}
