<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\CardRefund;

use App\Domain\Charge\Service\Provider\Amex\AmexCommandBuilder;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Domain\Refund\Service\ProviderRefund;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Provider\Amex\Enum\AmexOrderStatus;
use App\Provider\ArcPayments\ArcPaymentsService;
use App\Provider\Common\ProviderProcessingStatus;

class ArcPaymentsRefund extends ProviderRefund implements CardRefundApplierInterface
{
    public function __construct(
        private readonly ArcPaymentsService $providerService,
        private readonly AmexCommandBuilder $commandBuilder,
    ) {
    }

    public function hasSupport(Provider $provider): bool
    {
        return $provider->isArcPayments();
    }

    public function apply(Refund $refund): ?ProviderRefundedDto
    {
        $charge = $refund->getCheckoutCharge();
        $orderId = $charge->getOrderReference();
        $transactionId = $charge->getProviderRefId();

        if ($orderId && $transactionId) {
            $result = $this->providerService->refund($this->commandBuilder->createRefundCommand($refund, true));
        } else {
            return null;
        }

        return ProviderRefundedDto::create(
            $this->matchStatus($result->orderStatus),
            $result->providerRefId,
            null,
            $result->declineReason,
        );
    }

    private function matchStatus(AmexOrderStatus $status): ProviderProcessingStatus
    {
        return match ($status) {
            AmexOrderStatus::AUTHENTICATED,
            AmexOrderStatus::AUTHENTICATION_INITIATED,
            AmexOrderStatus::AUTHENTICATION_UNSUCCESSFUL,
            AmexOrderStatus::AUTHENTICATION_NOT_NEEDED,
            AmexOrderStatus::AUTHORIZED,
            AmexOrderStatus::CAPTURED,
            AmexOrderStatus::CANCELLED,
            AmexOrderStatus::FAILED,
            AmexOrderStatus::INITIATED,
            AmexOrderStatus::PARTIALLY_CAPTURED, => ProviderProcessingStatus::FAILED,

            AmexOrderStatus::REFUNDED,
            AmexOrderStatus::PARTIALLY_REFUNDED,
            AmexOrderStatus::EXCESSIVELY_REFUNDED => ProviderProcessingStatus::SUCCEEDED,

            default => ProviderProcessingStatus::PROCESSING,
        };
    }
}
