<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class AffirmCheckStatusService implements CheckStatusServiceInterface
{
    public function __construct(
        private readonly AffirmFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isAffirm() ?? false;
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        return $this->flow->check($charge);
    }
}
