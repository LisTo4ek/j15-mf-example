<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Tp;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Provider\Common\Helper\CardholderNameExtractor;
use App\Provider\Common\Helper\ExpirationYearNormalizer;
use App\Provider\TotalProcessing\Command\TpPaymentCaptureCommand;
use App\Provider\TotalProcessing\Command\TpPaymentCommand;
use App\Provider\TotalProcessing\Command\TpPaymentVoidCommand;
use App\Provider\TotalProcessing\Dto\TpCardDto;
use App\Provider\TotalProcessing\Dto\TpCustomerDto;

class TpCommandBuilder
{
    public function createPaymentCommand(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        bool $threeDSecure,
    ): TpPaymentCommand {
        $cardDto = $this->buildCard($cardDetailsDto);
        $customerDto = $threeDSecure ? $this->buildCustomer($charge->getCheckout()) : null;

        return new TpPaymentCommand(
            $charge->getOrderReference(),
            $charge->getAmount(),
            $charge->getCurrency()->value,
            $cardDto,
            $customerDto,
            $threeDSecure ? '03' : '02',
        );
    }

    public function createPaymentCaptureCommand(
        CheckoutCharge $charge,
        string $transactionReference,
        float $amount,
    ): TpPaymentCaptureCommand {
        return new TpPaymentCaptureCommand(
            $transactionReference,
            $amount,
            $charge->getCurrency()->value,
        );
    }

    public function createPaymentVoidCommand(
        string $transactionReference,
    ): TpPaymentVoidCommand {
        return new TpPaymentVoidCommand(
            $transactionReference,
        );
    }

    protected function buildCard(CardDetailsDto $cardDetailsDto): TpCardDto
    {
        [$firstName, $lastName] = CardholderNameExtractor::extract($cardDetailsDto->cardholderName);

        return new TpCardDto(
            $firstName,
            $lastName,
            $cardDetailsDto->cardNumber,
            $cardDetailsDto->cardExpMonth,
            ExpirationYearNormalizer::normalizer($cardDetailsDto->cardExpYear),
            $cardDetailsDto->cardSecurityCode,
        );
    }

    protected function buildCustomer(Checkout $checkout): TpCustomerDto
    {
        return new TpCustomerDto(
            $checkout->getIp(),
            $checkout->getUserAgent(),
        );
    }
}
