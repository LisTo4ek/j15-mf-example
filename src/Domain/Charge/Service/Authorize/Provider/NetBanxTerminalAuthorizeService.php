<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\GetCardDetailsTrait;
use App\Domain\Charge\Service\Provider\NetBanx\NetBanxStatusMatcher;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\TransactionDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionType;
use App\Provider\NetBanx\Command\PaymentCommand;
use App\Provider\NetBanx\NetBanxService;

class NetBanxTerminalAuthorizeService implements AuthorizeServiceInterface
{
    use GetCardDetailsTrait;

    public function __construct(
        private readonly NetBanxService $providerService,
        private readonly CardCryptService $cardCryptService,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider->isNetBanx()
            && $charge->getPaymentOption()->anyTerminalCard()
            && $charge->getType()->isPayment()
            && $charge->getCheckoutPayment()->getPaymentCard();
    }

    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        $paymentCard = $charge->getCheckoutPayment()->getPaymentCard();

        $cardDetailsDto = $this->getCardDetails($paymentCard);

        $command = PaymentCommand::create(
            $charge->getAmount(),
            $charge->getCurrency()->value,
            $charge->getOrderReference(),
            $cardDetailsDto->cardNumber,
            $cardDetailsDto->cardExpMonth,
            $cardDetailsDto->cardExpYear,
            $cardDetailsDto->cardSecurityCode,
            null,
            $charge->getCheckout()->getAddress()->getZip(),
            null,
            null
        );

        $result = $this->providerService->purchase($command);

        $transactions = [];
        $transactions[] = new TransactionDto(
            TransactionType::CAPTURE,
            NetBanxStatusMatcher::matchStatus($result->status),
            $charge->getAmount(),
            $result->providerRefId,
            $result->declineReason,
        );

        return AuthorizeResultDto::create($transactions);
    }
}
