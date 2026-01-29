<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\AffirmDetailsDto;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Checkout\Dto\CheckoutCreateDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\PointsDetailsDto;
use App\Domain\Checkout\Dto\PromoCodeDetailsDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Checkout\Dto\VoucherDetailsDto;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\Helper\ZipFilter;
use App\Entity\Checkout;
use App\Entity\Customer;
use App\Entity\PaymentAffirm;
use App\Entity\PaymentCard;
use App\Entity\PaymentPoints;
use App\Entity\PaymentPromoCode;
use App\Entity\PaymentVoucher;

final readonly class CheckoutBuilder
{
    private function __construct(
        private Checkout $checkout
    ) {
    }

    public static function create(CheckoutCreateDto $dto): self
    {
        $checkout = CheckoutFactory::create(
            $dto->refId,
            \trim($dto->locale),
            \trim($dto->ip),
            \trim($dto->userAgent),
            $dto->amount,
            $dto->currency,
            $dto->flowType,
            $dto->isRevenue,
            $dto->pqId,
        );

        return new self($checkout);
    }

    public static function update(Checkout $checkout, CheckoutUpdateMessage $message): self
    {
        if ($message->pqId !== $checkout->getPqId()) {
            $checkout->setPqId($message->pqId);
        }

        return new self($checkout);
    }

    public function buildTrip(?TripDto $dto): self
    {
        if ($dto) {
            $this->checkout->getTrip()->getSegments()->clear();
            foreach ($dto->segments as $segmentDto) {
                CheckoutTripSegmentFactory::create(
                    $this->checkout->getTrip(),
                    $segmentDto->departureAt,
                    $segmentDto->origin,
                    $segmentDto->destination,
                );
            }
        }

        return $this;
    }

    public function buildCustomer(?Customer $customer): self
    {
        $this->checkout->setCustomer($customer);

        return $this;
    }

    public function buildContact(?ContactDto $dto): self
    {
        if ($dto) {
            $this->checkout->getContact()->setEmail($dto->email);
            $this->checkout->getContact()->setPhone($dto->phone);
            $this->checkout->getContact()->setName($dto->name);
        }

        return $this;
    }

    public function buildAddress(?AddressDto $dto): self
    {
        if ($dto) {
            $this->checkout->getAddress()->setLine1($dto->line1);
            $this->checkout->getAddress()->setLine2($dto->line2 ?? '');
            $this->checkout->getAddress()->setCountry($dto->country);
            $this->checkout->getAddress()->setCity($dto->city);
            $this->checkout->getAddress()->setState($dto->state ?? '');
            $this->checkout->getAddress()->setZip(ZipFilter::filter($dto->zip));
        }

        return $this;
    }

    /**
     * @param array<CheckoutItemDto>|null $items
     */
    public function buildItems(?array $items): self
    {
        if ($items !== null) {
            $this->checkout->clearItems();
            $itemsAmount = 0.0;
            foreach ($items as $itemDto) {
                $itemsAmount += $itemDto->amount;
                CheckoutItemFactory::create(
                    $this->checkout,
                    $itemDto->type,
                    $itemDto->amount,
                    $itemDto->description,
                    $itemDto->amountDiff,
                );
            }

            if (!empty($items)) {
                $this->checkout->setAmount($itemsAmount);
            }
        }

        return $this;
    }

    /**
     * @param array<CheckoutPaymentDto>|null $payments
     */
    public function buildPayments(?array $payments): self
    {
        if ($payments !== null) {
            $this->checkout->clearPayments();
            foreach ($payments as $payment) {
                if ($payment->createdFrom) {
                    $paymentCard = $payment->createdFrom->getPaymentCard();
                    $paymentPoints = $payment->createdFrom->getPaymentPoints();
                    $paymentAffirm = $payment->createdFrom->getPaymentAffirm();
                    $paymentVoucher = $payment->createdFrom->getPaymentVoucher();
                    $paymentPromoCode = $payment->createdFrom->getPaymentPromoCode();
                } else {
                    $paymentCard = $this->createPaymentCard($payment->cardDetails);
                    $paymentPoints = $this->createPaymentPoints($payment->pointsDetails);
                    $paymentAffirm = $this->createPaymentAffirm($payment->affirmDetails);
                    $paymentVoucher = $this->createPaymentVoucher($payment->voucherDetails);
                    $paymentPromoCode = $this->createPaymentPromoCode($payment->promoCodeDetails);
                }

                CheckoutPaymentFactory::create(
                    $this->checkout,
                    $payment->paymentOption,
                    $payment->amount,
                    $payment->createdFrom,
                    $paymentCard,
                    $paymentPoints,
                    $paymentAffirm,
                    $paymentVoucher,
                    $paymentPromoCode,
                );
            }
        }

        return $this;
    }

    public function getResult(): Checkout
    {
        return $this->checkout;
    }

    private function createPaymentCard(?CardDetailsDto $cardDetails): ?PaymentCard
    {
        return $cardDetails
            ? PaymentCardFactory::create(
                $cardDetails->cardholderName,
                $cardDetails->cardNumber,
                $cardDetails->cardExpMonth,
                $cardDetails->cardExpYear,
                $cardDetails->cardSecurityCode,
                $cardDetails->brand,
                $cardDetails->last4digits,
                $cardDetails->cryptoProvider,
            )
            : null;
    }

    private function createPaymentPoints(?PointsDetailsDto $pointsDetails): ?PaymentPoints
    {
        return $pointsDetails
            ? PaymentPointsFactory::create(
                $pointsDetails->type,
                $pointsDetails->quantity
            )
            : null;
    }

    private function createPaymentAffirm(?AffirmDetailsDto $affirmDetails): ?PaymentAffirm
    {
        return $affirmDetails
            ? PaymentAffirmFactory::create(
                $affirmDetails->orderId,
                $affirmDetails->affirmCheckoutId
            )
            : null;
    }

    private function createPaymentVoucher(?VoucherDetailsDto $voucherDetailsDto): ?PaymentVoucher
    {
        return $voucherDetailsDto
            ? PaymentVoucherFactory::create(
                $voucherDetailsDto->code,
            )
            : null;
    }

    private function createPaymentPromoCode(?PromoCodeDetailsDto $promoCodeDetails): ?PaymentPromoCode
    {
        return $promoCodeDetails
            ? PaymentPromoCodeFactory::create(
                $promoCodeDetails->code,
            )
            : null;
    }
}
