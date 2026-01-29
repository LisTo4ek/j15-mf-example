<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\Provider\Yapily\YapilyFlow;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\NextStepDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class YapilyAuthorizeService implements AuthorizeServiceInterface
{
    public function __construct(
        private readonly YapilyFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool
    {
        return $provider === Provider::YAPILY
            && $charge->getPaymentOption() === PaymentOption::PAY_BY_BANK
            && $charge->getType() === CheckoutChargeType::PAYMENT;
    }

    /**
     * @throws ProviderConstraintViolationException
     * @throws ProviderConfigurationException
     */
    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        $transactions = [];
        $result = $this->flow->pay($charge, $transactions);

        return AuthorizeResultDto::create(
            transactions: $transactions,
            nextStep: $result->hostedUrl ? NextStepDto::create('GET', $result->hostedUrl, false) : null,
        );
    }
}
