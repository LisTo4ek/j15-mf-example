<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Tp;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\TotalProcessing\Command\TpPaymentCommand;
use App\Provider\TotalProcessing\Dto\TpResultDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\TotalProcessingService;

class TpFlow
{
    public function __construct(
        protected readonly TotalProcessingService $providerService,
        protected readonly TpCommandBuilder $commandBuilder,
        protected readonly TpTransactionBuilder $transactionBuilder,
        protected readonly bool $strict3DSMode,
    ) {
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function authorize(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        bool $threeDSecure,
        array &$transactions,
    ): TpResultDto {
        $command = $this->commandBuilder->createPaymentCommand($charge, $cardDetailsDto, $threeDSecure);

        if ($threeDSecure && $this->strict3DSMode) {
            $check3DSResult = $this->check3DSSupport($command);

            if ($check3DSResult->code === TpPaymentCode::REJECTED) {
                $transactions[] = $this->transactionBuilder->fromResult(
                    TransactionType::AUTHORIZATION,
                    $charge->getAmount(),
                    $check3DSResult,
                );

                return $check3DSResult->withFinalStatus(true);
            }
        }

        $result = $this->providerService->authorize($command);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::AUTHORIZATION,
            $charge->getAmount(),
            $result,
        );

        if ($result->type?->isCapture()) {
            // Authorize can capture the amount, so we need to create a capture transaction in this case.
            $transactions[] = $this->transactionBuilder->fromResult(
                TransactionType::CAPTURE,
                $charge->getAmount(),
                $result,
            );
        }

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function purchase(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
    ): TpResultDto {
        $command = $this->commandBuilder->createPaymentCommand($charge, $cardDetailsDto, false);
        $result = $this->providerService->purchase($command);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::CAPTURE,
            $charge->getAmount(),
            $result,
        );

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function capture(
        CheckoutCharge $charge,
        string $transactionReference,
        float $amount,
        array &$transactions,
    ): TpResultDto {
        $command = $this->commandBuilder->createPaymentCaptureCommand($charge, $transactionReference, $amount);
        $result = $this->providerService->capture($command);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::CAPTURE,
            $amount,
            $result,
        );

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function void(
        CheckoutCharge $charge,
        string $transactionReference,
        array &$transactions,
    ): TpResultDto {
        $command = $this->commandBuilder->createPaymentVoidCommand($transactionReference);
        $result = $this->providerService->void($command);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::VOID,
            $charge->getAmount(),
            $result,
        );

        return $result;
    }

    private function check3DSSupport(TpPaymentCommand $command): TpResultDto
    {
        return $this->providerService->checkThreeDSecureSupport($command);
    }
}
