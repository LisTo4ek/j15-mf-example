<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Stripe;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Helper\StringValueConverter;
use App\Entity\CheckoutCharge;
use App\Provider\Stripe\Command\PaymentCommand;
use App\Provider\Stripe\Command\PaymentIntentCancelCommand;
use App\Provider\Stripe\Command\PaymentIntentCaptureCommand;
use Symfony\Component\Uid\Uuid;

class StripeCommandBuilder
{
    public function createPaymentCommand(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        bool $capture,
        bool $is3ds,
        ?string $descriptorSuffix,
    ): PaymentCommand {
        $address = $charge->getCheckout()->getAddress();
        $contact = $charge->getCheckout()->getContact();
        $checkout = $charge->getCheckout();

        return PaymentCommand::create(
            $capture,
            $charge->getOrderReference(),
            $charge->getAmount(),
            $charge->getCurrency()->value,
            $cardDetailsDto->cardNumber,
            $cardDetailsDto->cardExpMonth,
            $cardDetailsDto->cardExpYear,
            $cardDetailsDto->cardSecurityCode,
            $cardDetailsDto->cardholderName,
            $is3ds,
            StringValueConverter::emptyToNull($contact->getEmail()),
            $is3ds ? StringValueConverter::emptyToNull($address->getZip()) : null,
            $is3ds ? StringValueConverter::emptyToNull($address->getLine1()) : null,
            $is3ds ? StringValueConverter::emptyToNull($address->getLine2()) : null,
            $is3ds ? StringValueConverter::emptyToNull($address->getCountry()) : null,
            $is3ds ? StringValueConverter::emptyToNull($address->getCity()) : null,
            $is3ds ? StringValueConverter::emptyToNull($address->getState()) : null,
            $is3ds ? $checkout->getIp() : null,
            $is3ds ? $checkout->getUserAgent() : null,
            $descriptorSuffix,
        );
    }

    public function createPaymentIntentCaptureCommand(
        CheckoutCharge $charge,
        string $paymentIntentId,
        float $amount,
    ): PaymentIntentCaptureCommand {
        $transactionId = Uuid::v6()->toRfc4122();

        return PaymentIntentCaptureCommand::create(
            paymentIntentId: $paymentIntentId,
            transactionId: $transactionId,
            amount: $amount,
            currency: $charge->getCurrency()->value,
        );
    }

    public function createPaymentIntentCancelCommand(
        string $transactionReference,
    ): PaymentIntentCancelCommand {
        return PaymentIntentCancelCommand::create(
            $transactionReference,
        );
    }
}
