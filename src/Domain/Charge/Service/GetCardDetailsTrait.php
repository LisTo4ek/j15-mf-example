<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Entity\PaymentCard;

trait GetCardDetailsTrait
{
    protected function getCardDetails(PaymentCard $paymentCard): CardDetailsDto
    {
        return $this->cardCryptService->decryptCardData(
            CardDetailsDto::create(
                $paymentCard->getCardholderName(),
                $paymentCard->getNumberHash(),
                $paymentCard->getExpMonthHash(),
                $paymentCard->getExpYearHash(),
                $paymentCard->getCvvHash(),
                $paymentCard->getCryptoProvider(),
            )
        );
    }
}
