<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Domain\Refund\Service\CardRefund\CardRefundApplierInterface;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Entity\Enum\PaymentOption;
use App\Entity\Refund;

class CardRefundService implements RefundApplierInterface
{
    /** @param iterable<CardRefundApplierInterface> $cardRefundAppliers */
    public function __construct(
        private readonly iterable $cardRefundAppliers
    ) {
    }

    public function hasSupport(PaymentOption $paymentOption): bool
    {
        return $paymentOption->anyCard() || $paymentOption->isAffirm();
    }

    public function apply(Refund $refund): ?ProviderRefundedDto
    {
        foreach ($this->cardRefundAppliers as $refundApplier) {
            if ($refundApplier->hasSupport($refund->getProvider())) {
                return $refundApplier->apply($refund);
            }
        }

        return null;
    }
}
