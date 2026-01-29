<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\Amex\AmexThreeDSecureStatusMatcher;
use App\Domain\Charge\Service\Provider\ArcPayments\ArcPaymentsFlow;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\PaymentCard;

class ArcPaymentsCheckStatusService implements CheckStatusServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly ArcPaymentsFlow $flow,
        private readonly CardCryptService $cardCryptService,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isArcPayments() ?? false;
    }

    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        /** @var PaymentCard $paymentCard */
        $paymentCard = $charge->getCheckoutPayment()->getPaymentCard();

        $cardDetailsDto = $this->getCardDetails($paymentCard);

        $transactions = [];
        $result = $this->flow->retrieveAndAuthorize($charge, $cardDetailsDto, $transactions, true);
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
