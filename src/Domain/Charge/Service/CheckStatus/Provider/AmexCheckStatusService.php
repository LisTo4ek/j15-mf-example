<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
use App\Domain\Charge\Service\Provider\Amex\AmexThreeDSecureStatusMatcher;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\PaymentCard;

class AmexCheckStatusService implements CheckStatusServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly AmexFlow $flow,
        private readonly CardCryptService $cardCryptService,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isAmex() ?? false;
    }

    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        /** @var PaymentCard $paymentCard */
        $paymentCard = $charge->getCheckoutPayment()->getPaymentCard();

        $cardDetailsDto = $this->getCardDetails($paymentCard);

        $transactions = [];
        $result = $this->flow->retrieveAndAuthorize($charge, $cardDetailsDto, $transactions);

        if (!$result) {
            return null;
        }

        if ($result->notFound) {
            return CheckResultDto::create(notFound: true);
        }

        $threeDStatus = AmexThreeDSecureStatusMatcher::matchStatus($result->authenticationStatus);

        return CheckResultDto::create(
            $transactions,
            $threeDStatus,
            $result->nextStep,
        );
    }
}
