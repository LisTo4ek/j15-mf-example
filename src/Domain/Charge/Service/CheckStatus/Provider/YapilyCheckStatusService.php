<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\Provider\Yapily\YapilyFlow;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Provider\Yapily\Enum\YapilyStatus;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class YapilyCheckStatusService implements CheckStatusServiceInterface
{
    public function __construct(
        private readonly YapilyFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProviderAccount()?->getProvider() === Provider::YAPILY;
    }

    /**
     * @throws ProviderConstraintViolationException
     */
    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        $transactions = [];
        $result = $this->flow->check($charge, $transactions);

        if (!$result) {
            return null;
        }

        if ($result->status === YapilyStatus::NOT_FOUND) {
            return CheckResultDto::create(notFound: true);
        }

        return CheckResultDto::create(
            transactions: $transactions,
        );
    }
}
