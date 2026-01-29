<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\AuthorizeResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class AffirmAuthorizeService implements AuthorizeServiceInterface
{
    public function __construct(
        private readonly AffirmFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider->isAffirm()
            && $charge->getPaymentOption()->isAffirm()
            && $charge->getType()->isPayment()
            && $charge->getCheckoutPayment()->getPaymentAffirm();
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        return $this->flow->authorize($charge);
    }
}
