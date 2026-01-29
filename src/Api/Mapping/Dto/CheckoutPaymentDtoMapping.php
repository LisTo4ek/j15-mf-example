<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Request\Resource\ApiCheckoutPayment;
use App\Domain\Checkout\Dto\AffirmDetailsDto;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Checkout\Dto\CardTokenDetailsDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\PointsDetailsDto;
use App\Domain\Checkout\Dto\PromoCodeDetailsDto;
use App\Domain\Checkout\Dto\VoucherDetailsDto;
use App\Entity\Enum\PaymentOption;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class CheckoutPaymentDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiCheckoutPayment($config);
    }

    private function fromApiCheckoutPayment(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiCheckoutPayment::class, CheckoutPaymentDto::class)
            ->forMember(
                'paymentOption',
                Operation::mapFrom(
                    static fn (ApiCheckoutPayment $apiPayment) => PaymentOption::from($apiPayment->paymentOption ?? '')
                )
            )
            ->forMember(
                'pointsDetails',
                Operation::mapTo(PointsDetailsDto::class)
            )
            ->forMember(
                'cardDetails',
                Operation::mapTo(CardDetailsDto::class)
            )
            ->forMember(
                'voucherDetails',
                Operation::mapTo(VoucherDetailsDto::class)
            )
            ->forMember(
                'promoCodeDetails',
                Operation::mapTo(PromoCodeDetailsDto::class)
            )
            ->forMember(
                'affirmDetails',
                Operation::mapTo(AffirmDetailsDto::class)
            )
            ->forMember(
                'cardTokenDetails',
                Operation::mapTo(CardTokenDetailsDto::class)
            )
            ->forMember(
                'createdFrom',
                Operation::setTo(null)
            )
            ->forMember(
                'amount',
                Operation::mapFrom(
                    static fn (ApiCheckoutPayment $apiPayment) => ApiMoneyMapper::fromApiMoney(
                        $apiPayment->amount ?? 0
                    )
                )
            );
    }
}
