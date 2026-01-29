<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\ArcPayments\ArcPaymentsFlow;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\PaymentCard;

class ArcPaymentsTerminalAuthorizeService implements AuthorizeServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly CardCryptService $cardCryptService,
        private readonly ArcPaymentsFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider->isArcPayments()
            && $charge->getPaymentOption()->anyTerminalCard()
            && $charge->getType()->isPaymentOrCardValidation()
            && $charge->getCheckoutPayment()->getPaymentCard();
    }

    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        /** @var PaymentCard $paymentCard */
        $paymentCard = $charge->getCheckoutPayment()->getPaymentCard();

        $cardDetailsDto = $this->getCardDetails($paymentCard);

        $transactions = [];
        $this->flow->purchase($charge, $cardDetailsDto, null, $charge->getAmount(), $transactions);

        return AuthorizeResultDto::create($transactions);
    }
}
