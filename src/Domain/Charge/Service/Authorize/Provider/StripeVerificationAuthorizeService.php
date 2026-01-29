<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;

class StripeVerificationAuthorizeService implements AuthorizeServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly CardCryptService $cardCryptService,
        private readonly StripeFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider->isStripe()
            && $charge->getPaymentOption()->anyCard()
            && $charge->getType()->isVerification()
            && $charge->getCheckoutPayment()->getPaymentCard();
    }

    /**
     * @throws \Throwable
     */
    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        $paymentCard = $charge->getCheckoutPayment()->getPaymentCard();

        $cardDetailsDto = $this->getCardDetails($paymentCard);

        $transactions = [];

        $result = $this->flow->authorize($charge, $cardDetailsDto, $transactions, false);

        return AuthorizeResultDto::create(
            transactions: $transactions,
            threeDSecureStatus: $result->threeDSecureStatus,
            nextStep: $result->nextStep,
            isFinalStatus: $result->isFinalStatus,
        );
    }
}
