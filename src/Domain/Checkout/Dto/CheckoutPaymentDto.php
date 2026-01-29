<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use Symfony\Component\Validator\Constraints\Valid;

final class CheckoutPaymentDto
{
    private function __construct(
        public readonly PaymentOption $paymentOption,
        public float $amount,
        #[Valid]
        public readonly ?PointsDetailsDto $pointsDetails,
        public ?CardDetailsDto $cardDetails,
        public ?AffirmDetailsDto $affirmDetails,
        public ?CardTokenDetailsDto $cardTokenDetails,
        public ?VoucherDetailsDto $voucherDetails,
        public ?PromoCodeDetailsDto $promoCodeDetails,
        public ?CheckoutPayment $createdFrom,
    ) {
    }

    public static function create(
        PaymentOption $paymentOption,
        float $amount = 0.0,
        ?PointsDetailsDto $pointsDetails = null,
        ?CardDetailsDto $cardDetails = null,
        ?AffirmDetailsDto $affirmDetails = null,
        ?CardTokenDetailsDto $cardTokenDetails = null,
        ?VoucherDetailsDto $voucherDetails = null,
        ?PromoCodeDetailsDto $promoCodeDetails = null,
        ?CheckoutPayment $createdFrom = null,
    ): self {
        return new self(
            $paymentOption,
            $amount,
            $pointsDetails,
            $cardDetails,
            $affirmDetails,
            $cardTokenDetails,
            $voucherDetails,
            $promoCodeDetails,
            $createdFrom
        );
    }

    public function withCardDetails(CardDetailsDto $cardDetailsDto): self
    {
        $new = clone $this;
        $new->cardDetails = $cardDetailsDto;

        return $new;
    }

    public function withVoucherDetails(VoucherDetailsDto $voucherDetailsDto): self
    {
        $new = clone $this;
        $new->voucherDetails = $voucherDetailsDto;

        return $new;
    }

    public function withPromoCodeDetails(PromoCodeDetailsDto $promoCodeDetails): self
    {
        $new = clone $this;
        $new->promoCodeDetails = $promoCodeDetails;

        return $new;
    }

    public function withCreatedFrom(CheckoutPayment $createdFrom): self
    {
        $new = clone $this;
        $new->createdFrom = $createdFrom;

        return $new;
    }

    public function withAmount(float $amount): self
    {
        $new = clone $this;
        $new->amount = $amount;

        return $new;
    }
}
