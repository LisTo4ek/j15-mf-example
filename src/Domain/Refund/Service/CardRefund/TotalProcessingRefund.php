<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\CardRefund;

use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Domain\Refund\Service\ProviderRefund;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use App\Provider\TotalProcessing\Command\PaymentRefundCommand;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\TotalProcessingService;

class TotalProcessingRefund extends ProviderRefund implements CardRefundApplierInterface
{
    public function __construct(
        private readonly TotalProcessingService $providerService
    ) {
    }

    public function hasSupport(Provider $provider): bool
    {
        return $provider->isTotalProcessing();
    }

    public function apply(Refund $refund): ProviderRefundedDto
    {
        /** @var string $providerRefId */
        $providerRefId = $refund->getCheckoutCharge()->getProviderRefId();

        $command = PaymentRefundCommand::create(
            $providerRefId,
            $refund->getAmount(),
            $refund->getCheckout()->getCurrency()->value
        );

        $result = $this->providerService->refundPayment($command);

        return ProviderRefundedDto::create(
            $this->matchStatus($result->code),
            $result->providerRefId,
            null,
            $result->declineReason,
        );
    }

    private function matchStatus(TpPaymentCode $status): ProviderProcessingStatus
    {
        return match ($status) {
            TpPaymentCode::SUCCESS => ProviderProcessingStatus::SUCCEEDED,
            TpPaymentCode::REJECTED => ProviderProcessingStatus::FAILED,
            default => ProviderProcessingStatus::PROCESSING,
        };
    }
}
