<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Charge\Service\Void\VoidServiceInterface;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class AffirmVoidService implements VoidServiceInterface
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
    public function void(CheckoutCharge $charge): ?VoidResultDto
    {
        return $this->flow->void($charge);
    }
}
