<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Yapily;

use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\Yapily\Dto\YapilyResultDto;
use App\Provider\Yapily\Enum\YapilyStatus;
use App\Provider\Yapily\YapilyConfig;
use App\Provider\Yapily\YapilyService;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class YapilyFlow
{
    public function __construct(
        private readonly YapilyService $providerService,
        private readonly YapilyCommandBuilder $commandBuilder,
        private readonly YapilyTransactionBuilder $transactionBuilder,
    ) {
    }

    /**
     * @param array<TransactionDto> $transactions
     *
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function pay(
        CheckoutCharge $charge,
        array &$transactions,
    ): YapilyResultDto {
        $command = $this->commandBuilder->pay($charge);

        $this->setupProvider($charge);
        $result = $this->providerService->createHostedRequest($command);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::CAPTURE,
            $charge->getAmount(),
            $result,
        );

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     *
     * @throws ProviderConstraintViolationException
     */
    public function check(
        CheckoutCharge $charge,
        array &$transactions,
    ): ?YapilyResultDto {
        $command = $this->commandBuilder->check($charge);
        if (!$command) {
            return YapilyResultDto::create(
                status: YapilyStatus::FAILED,
            );
        }

        $this->setupProvider($charge);
        $result = $this->providerService->checkStatus($command);

        if ($result) {
            $transactions[] = $this->transactionBuilder->fromResult(
                TransactionType::CAPTURE,
                $charge->getAmount(),
                $result,
            );
        }

        return $result;
    }

    /**
     * @throws ProviderConstraintViolationException
     */
    private function setupProvider(CheckoutCharge $charge): void
    {
        $config = YapilyConfig::init($charge->getProviderAccount()?->getSettings() ?? []);
        $this->providerService->setConfig($config);
    }
}
