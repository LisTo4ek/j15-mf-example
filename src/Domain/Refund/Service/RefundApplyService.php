<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Entity\Refund;

class RefundApplyService
{
    /** @param iterable<RefundApplierInterface> $refundAppliers */
    public function __construct(
        private readonly iterable $refundAppliers,
    ) {
    }

    public function apply(Refund $refund): ?ProviderRefundedDto
    {
        foreach ($this->refundAppliers as $refundApplier) {
            if ($refundApplier->hasSupport($refund->getCheckoutCharge()->getPaymentOption())) {
                return $refundApplier->apply($refund);
            }
        }

        return null;
    }
}
