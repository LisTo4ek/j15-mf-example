<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\CardRefund;

use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\TransactionDto;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Domain\Refund\Service\ProviderRefund;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;

class AffirmRefund extends ProviderRefund implements CardRefundApplierInterface
{
    public function __construct(
        private readonly AffirmFlow $flow,
    ) {
    }

    public function hasSupport(Provider $provider): bool
    {
        return $provider->isAffirm();
    }

    /**
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    public function apply(Refund $refund): ?ProviderRefundedDto
    {
        $charge = $refund->getCheckoutCharge();

        $result = $this->flow->refund($charge, $refund->getAmount());

        /**
         * @var TransactionDto|null $refundTransaction
         */
        $refundTransaction = $result->transactions[0] ?? null;
        if (!$refundTransaction) {
            return null;
        }

        return ProviderRefundedDto::create(
            status: $this->matchStatus($refundTransaction->status),
            providerRefId: $refundTransaction->providerRefId,
            declineReason: $refundTransaction->declineReason,
            created: $refundTransaction->processedAt,
            amount: $refundTransaction->amount,
        );
    }

    private function matchStatus(TransactionStatus $status): ProviderProcessingStatus
    {
        return match ($status) {
            TransactionStatus::SUCCESS => ProviderProcessingStatus::SUCCEEDED,
            TransactionStatus::FAILED => ProviderProcessingStatus::FAILED,
            default => ProviderProcessingStatus::PROCESSING,
        };
    }
}
