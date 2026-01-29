<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
use App\Domain\Charge\Service\Provider\Amex\AmexThreeDSecureStatusMatcher;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\PaymentCard;

class AmexVerificationAuthorizeService implements AuthorizeServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly CardCryptService $cardCryptService,
        private readonly AmexFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider->isAmex()
            && $charge->getPaymentOption()->anyCard()
            && $charge->getType()->isVerification()
            && $charge->getCheckoutPayment()->getPaymentCard();
    }

    /**
     * @throws \Throwable
     */
    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        /** @var PaymentCard $paymentCard */
        $paymentCard = $charge->getCheckoutPayment()->getPaymentCard();

        $cardDetailsDto = $this->getCardDetails($paymentCard);

        $transactions = [];

        $resultAuthorize = $this->flow->authorize($charge, $cardDetailsDto, null, $transactions);

        $threeDStatus = AmexThreeDSecureStatusMatcher::matchStatus($resultAuthorize->authenticationStatus);

        return AuthorizeResultDto::create(
            $transactions,
            $threeDStatus,
            $resultAuthorize->nextStep,
        );
    }
}
