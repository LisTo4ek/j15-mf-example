<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Stripe;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Checkout\Service\CustomClientProvider\CustomClientProviderService;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\Stripe\Command\PaymentCommand;
use App\Provider\Stripe\Command\PaymentIntentFetchCommand;
use App\Provider\Stripe\Command\PaymentIntentSearchCommand;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeResultDto;
use App\Provider\Stripe\StripeService;

class StripeFlow
{
    private bool $isTestMode;

    public function __construct(
        private readonly StripeService $providerService,
        private readonly StripeCommandBuilder $commandBuilder,
        private readonly StripeTransactionBuilder $transactionBuilder,
        private readonly CustomClientProviderService $customClientProviderService,
        private readonly bool $strict3DSMode,
        string $appEnv,
    ) {
        $this->isTestMode = $appEnv === 'test';
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function authorize(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
        bool $is3DSecureRequired,
    ): StripeResultDto {
        $command = $this->commandBuilder->createPaymentCommand(
            $charge,
            $cardDetailsDto,
            false,
            $is3DSecureRequired,
            $this->customClientProviderService->getProviderSuffix($charge->getCheckout())
        );

        $paymentMethod = null;
        if ($is3DSecureRequired && $this->strict3DSMode) {
            $check3DSResult = $this->check3DSSupport($command);

            if ($check3DSResult->status === StripePaymentIntentStatus::FAILED) {
                $this->processTransactions(
                    $check3DSResult,
                    TransactionType::AUTHORIZATION,
                    $charge->getAmount(),
                    $transactions,
                );

                return $check3DSResult->withFinalStatus(true);
            }

            $paymentMethod = $check3DSResult->id;
        }

        $resultDto = $this->providerService->authorize($command, $paymentMethod);

        $this->processTransactions($resultDto, TransactionType::AUTHORIZATION, $charge->getAmount(), $transactions);

        return $resultDto;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function purchase(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
    ): StripeResultDto {
        $command = $this->commandBuilder->createPaymentCommand(
            $charge,
            $cardDetailsDto,
            true,
            false,
            $this->customClientProviderService->getProviderSuffix($charge->getCheckout())
        );

        $resultDto = $this->providerService->payment($command);

        $this->processTransactions($resultDto, TransactionType::CAPTURE, $charge->getAmount(), $transactions);

        return $resultDto;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function capture(
        CheckoutCharge $charge,
        string $paymentIntentId,
        float $amount,
        array &$transactions,
    ): void {
        $command = $this->commandBuilder->createPaymentIntentCaptureCommand($charge, $paymentIntentId, $amount);
        $result = $this->providerService->capture($command);
        $transactions[] = $this->transactionBuilder->byCapture($result);
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function void(
        string $paymentIntentId,
        array &$transactions,
    ): void {
        $command = $this->commandBuilder->createPaymentIntentCancelCommand($paymentIntentId);
        $result = $this->providerService->void($command);
        $transactions[] = $this->transactionBuilder->byVoid($result);
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function check(
        CheckoutCharge $charge,
        array &$transactions,
    ): ?StripeResultDto {
        $providerTransactionId = $charge->getOrderReference();
        if (!$providerTransactionId) {
            return null;
        }

        $providerRefId = $charge->findTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();

        if ($providerRefId) {
            $command = PaymentIntentFetchCommand::create($providerRefId);

            $resultDto = $this->providerService->fetchPaymentIntent($command);
        } else {
            $command = PaymentIntentSearchCommand::create($providerTransactionId);

            $resultDto = $this->providerService->search($command);

            if (!$resultDto?->id) {
                // Stripe can fail on search first time.
                $this->isTestMode || \sleep(10);
                $resultDto = $this->providerService->search($command);
            }
        }

        if (!$resultDto?->id) {
            // We should avoid "Not found" response here - check it manually.
            return null;
        }

        $this->processTransactions($resultDto, null, $charge->getAmount(), $transactions);

        return $resultDto;
    }

    private function check3DSSupport(PaymentCommand $command): StripeResultDto
    {
        return $this->providerService->check3DSSupport($command);
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    private function processTransactions(
        StripeResultDto $resultDto,
        ?TransactionType $type,
        float $amount,
        array &$transactions,
    ): void {
        if (($resultDto->status->isFailed() || $resultDto->status->isProcessing()) && $type) {
            $transactionDto = $this->transactionBuilder->transactionByPayment(
                $type,
                $amount,
                $resultDto,
            );

            if ($transactionDto) {
                $transactions[] = $transactionDto;
            }
        } else {
            $transactions = \array_merge(
                $transactions,
                $this->transactionBuilder->transactionsByResult($amount, $resultDto)
            );
        }
    }
}
