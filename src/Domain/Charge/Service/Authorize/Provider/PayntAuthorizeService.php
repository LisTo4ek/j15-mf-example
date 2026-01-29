<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\Paynt\PayntFlow;
use App\Domain\Charge\Service\Provider\Tp\TpThreeDSecureStatusMatcher;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;

class PayntAuthorizeService implements AuthorizeServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly CardCryptService $cardCryptService,
        private readonly TpThreeDSecureStatusMatcher $threeDSecureStatusMatcher,
        private readonly PayntFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider->isPaynt()
            && $charge->getPaymentOption()->anyNotTerminalCard()
            && $charge->getType()->isPaymentOrCardValidation()
            && $charge->getCheckoutPayment()->getPaymentCard();
    }

    /**
     * @throws \Throwable
     */
    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        $cardDetails = $this->getCardDetails($charge->getCheckoutPayment()->getPaymentCard());

        $transactions = [];

        $result = $this->flow->authorize($charge, $cardDetails, true, $transactions);

        $threeDStatus = $this->threeDSecureStatusMatcher->matchStatus($result->eci);

        return AuthorizeResultDto::create(
            $transactions,
            $threeDStatus,
            $result->nextStep,
            false,
            $result->isFinalStatus
        );
    }
}
