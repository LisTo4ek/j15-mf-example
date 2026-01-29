<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\CaptureServiceInterface;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Entity\CheckoutCharge;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class AffirmCaptureService implements CaptureServiceInterface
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
    public function capture(CheckoutCharge $charge, ?float $amount): CaptureResultDto
    {
        return $this->flow->capture($charge, $amount);
    }
}
