<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CustomProviderAccount;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\ProviderAccount;
use App\Repository\ProviderAccount\ProviderAccountRepository;

class CustomProviderAccountService
{
    private const DEFAULT_ACCOUNT = 'default';

    private const CLIENT_ACCOUNTS = [
        CheckoutFlowType::BET->value => 'bet',
    ];

    public function __construct(
        private readonly ProviderAccountRepository $providerAccountRepository,
    ) {
    }

    public function getCustomProviderAccount(CheckoutCharge $charge): ?ProviderAccount
    {
        $flowType = $charge->getCheckout()->getFlowType();

        $clientAccount = $this->determineClientAccount($flowType);

        return $this->providerAccountRepository->getByProviderAndAccount(
            $charge->getProvider(),
            $clientAccount,
        );
    }

    private function determineClientAccount(?CheckoutFlowType $flowType): string
    {
        return match ($flowType) {
            CheckoutFlowType::BET => self::CLIENT_ACCOUNTS[$flowType->value],
            default => self::DEFAULT_ACCOUNT,
        };
    }
}
