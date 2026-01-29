<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\CardRefund;

use App\Domain\Helper\Money;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Domain\Refund\Service\ProviderRefund;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionType;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use App\Provider\Stripe\Command\PaymentIntentRefundCommand;
use App\Provider\Stripe\Dto\StripeTransactionStatus;
use App\Provider\Stripe\StripeService;

class StripeRefund extends ProviderRefund implements CardRefundApplierInterface
{
    public function __construct(
        private readonly StripeService $providerService
    ) {
    }

    public function hasSupport(Provider $provider): bool
    {
        return $provider->isStripe();
    }

    public function apply(Refund $refund): ?ProviderRefundedDto
    {
        $charge = $refund->getCheckoutCharge();
        $piId = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$piId) {
            return ProviderRefundedDto::create(
                ProviderProcessingStatus::FAILED,
                null,
                null,
                'Authorization reference is empty.',
            );
        }

        $result = $this->providerService->refund(
            PaymentIntentRefundCommand::create($piId, $refund->getAmount())
        );

        return ProviderRefundedDto::create(
            $this->matchStatus($result->status),
            $result->refundId ?? $result->paymentIntentId,
            null,
            $result->declineReason,
            $result->created,
            Money::toFloat($result->amount),
        );
    }

    private function matchStatus(StripeTransactionStatus $status): ProviderProcessingStatus
    {
        return match ($status) {
            StripeTransactionStatus::SUCCEEDED => ProviderProcessingStatus::SUCCEEDED,
            StripeTransactionStatus::FAILED => ProviderProcessingStatus::FAILED,
            default => ProviderProcessingStatus::PROCESSING,
        };
    }
}
