<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Yapily;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\Yapily\Command\YapilyCheckCommand;
use App\Provider\Yapily\Command\YapilyPayCommand;

class YapilyCommandBuilder
{
    public function pay(CheckoutCharge $charge): YapilyPayCommand
    {
        return new YapilyPayCommand(
            $charge->getOrderReference(),
            (string) $charge->getId(),
            $charge->getAmount(),
            $charge->getCurrency(),
        );
    }

    public function check(CheckoutCharge $charge): ?YapilyCheckCommand
    {
        $providerRefId = $this->getCaptureProviderRefId($charge);

        return $providerRefId ? new YapilyCheckCommand($providerRefId) : null;
    }

    private function getCaptureProviderRefId(CheckoutCharge $charge): ?string
    {
        return $charge->findTransaction(TransactionType::CAPTURE)?->getProviderRefId();
    }
}
