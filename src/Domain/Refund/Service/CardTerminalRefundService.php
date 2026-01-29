<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Domain\Refund\Service\CardTerminalRefund\CardTerminalRefundApplierInterface;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Entity\Enum\PaymentOption;
use App\Entity\Refund;

class CardTerminalRefundService implements RefundApplierInterface
{
    /** @param iterable<CardTerminalRefundApplierInterface> $cardTerminalRefundAppliers */
    public function __construct(
        private readonly iterable $cardTerminalRefundAppliers,
    ) {
    }

    public function hasSupport(PaymentOption $paymentOption): bool
    {
        return $paymentOption->isCardTerminal();
    }

    public function apply(Refund $refund): ?ProviderRefundedDto
    {
        foreach ($this->cardTerminalRefundAppliers as $refundApplier) {
            if ($refundApplier->hasSupport($refund->getProvider())) {
                return $refundApplier->apply($refund);
            }
        }

        return null;
    }
}
