<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\ArcPayments;

use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\ArcPayments\ArcPaymentsService;

/**
 * @property ArcPaymentsCommandBuilder $commandBuilder
 * @property ArcPaymentsService        $providerService
 */
class ArcPaymentsFlow extends AmexFlow
{
    /**
     * @param array<TransactionDto> $transactions
     */
    public function purchase(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        ?string $transactionReference,
        float $amount,
        array &$transactions,
    ): AmexResultDto {
        $purchaseCommand = $this->commandBuilder->createPurchaseCommand(
            $charge,
            $cardDetailsDto,
            $transactionReference,
            $amount,
        );

        $result = $this->providerService->purchase($purchaseCommand);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::AUTHORIZATION,
            $amount,
            $result,
        );

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::CAPTURE,
            $amount,
            $result,
        );

        return $result;
    }
}
