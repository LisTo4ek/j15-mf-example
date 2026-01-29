<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Affirm;

use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\CaptureResultDto;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\RefundResultDto;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\Affirm\AffirmConfig;
use App\Provider\Affirm\AffirmService;
use App\Provider\Affirm\Dto\AffirmErrorDto;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

// TODO: add Tests
class AffirmFlow
{
    private const string ERROR = 'Authorization or account is not set.';

    public function __construct(
        private readonly AffirmCommandBuilder $commandBuilder,
        private readonly AffirmService $providerService,
        private readonly AffirmTransactionBuilder $transactionBuilder,
    ) {
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function authorize(CheckoutCharge $charge): AuthorizeResultDto
    {
        if (!self::validateCharge($charge)) {
            return AuthorizeResultDto::fail($charge->getAmount(), 'Provider account is not set.');
        }

        $command = $this->commandBuilder->authorize($charge);

        $this->setupConfig($charge);
        $result = $this->providerService->authorize($command);

        $transactions = $this->transactionBuilder->build($result, TransactionType::AUTHORIZATION, null);

        return AuthorizeResultDto::create($transactions);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function capture(CheckoutCharge $charge, ?float $amount): CaptureResultDto
    {
        $chargeId = $charge->findTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$chargeId || !self::validateCharge($charge)) {
            return CaptureResultDto::fail($amount, self::ERROR);
        }

        $amount ??= $charge->getAmount();
        if ($amount < $charge->getAmount()) {
            return CaptureResultDto::fail($amount, 'Partial capture is not supported.');
        }

        $command = $this->commandBuilder->capture($charge, $chargeId);

        $this->setupConfig($charge);
        $result = $this->providerService->capture($command);

        $transactions = $this->transactionBuilder->build($result, TransactionType::CAPTURE, $chargeId);

        return CaptureResultDto::create($transactions);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function void(CheckoutCharge $charge): VoidResultDto
    {
        $chargeId = $charge->findTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$chargeId || !self::validateCharge($charge)) {
            return VoidResultDto::fail($charge->getAmount(), self::ERROR);
        }

        $command = $this->commandBuilder->void($chargeId);

        $this->setupConfig($charge);
        $result = $this->providerService->void($command);

        $transactions = $this->transactionBuilder->build($result, TransactionType::VOID, $chargeId);

        return VoidResultDto::create($transactions);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function refund(CheckoutCharge $charge, float $amount): RefundResultDto
    {
        $chargeId = $charge->findTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$chargeId || !self::validateCharge($charge)) {
            return RefundResultDto::fail($charge->getAmount(), self::ERROR);
        }

        $command = $this->commandBuilder->refund($chargeId, $amount);

        $this->setupConfig($charge);
        $result = $this->providerService->refund($command);

        $transactions = $this->transactionBuilder->build($result, TransactionType::REFUND, $chargeId);

        return RefundResultDto::create($transactions);
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function check(CheckoutCharge $charge): ?CheckResultDto
    {
        $chargeId = $charge->findTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$chargeId || !self::validateCharge($charge)) {
            return null;
        }

        $command = $this->commandBuilder->fetch($chargeId);

        $this->setupConfig($charge);
        $result = $this->providerService->fetch($command);
        if ($result instanceof AffirmErrorDto) {
            // TODO: not found case.
            // if ($result->notFound) {
            //    return CheckResultDto::create(notFound: true);
            // }
            return null;
        }

        $transactions = $this->transactionBuilder->build($result, null, $chargeId);

        return CheckResultDto::create($transactions);
    }

    /**
     * @throws ProviderConstraintViolationException
     */
    private function setupConfig(CheckoutCharge $charge): void
    {
        $config = AffirmConfig::init($charge->getProviderAccount()?->getSettings() ?? []);
        $this->providerService->setConfig($config);
    }

    private static function validateCharge(CheckoutCharge $charge): bool
    {
        return $charge->getCheckoutPayment()->getPaymentAffirm() !== null
            && $charge->getProviderAccount() !== null;
    }
}
