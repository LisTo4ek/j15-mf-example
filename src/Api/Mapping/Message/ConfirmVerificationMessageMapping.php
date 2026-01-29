<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Message\ConfirmVerificationMessage;
use App\Entity\CheckoutCharge;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use Doctrine\ORM\EntityManagerInterface;

final readonly class ConfirmVerificationMessageMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(PaymentVerificationContentDto::class, ConfirmVerificationMessage::class)
            ->forMember(
                'charge',
                fn (PaymentVerificationContentDto $dto): CheckoutCharge => $this->em->find(
                    CheckoutCharge::class,
                    $dto->chargeId
                )
            )
            ->forMember(
                'contentDto',
                static fn (PaymentVerificationContentDto $dto): PaymentVerificationContentDto => $dto
            );
    }
}
