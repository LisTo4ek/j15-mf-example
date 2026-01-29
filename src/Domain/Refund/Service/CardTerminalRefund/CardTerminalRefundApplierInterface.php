<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\CardTerminalRefund;

use App\Domain\Refund\Service\ProviderRefundApplierInterface;
use App\Domain\Refund\Service\RefundInterface;

interface CardTerminalRefundApplierInterface extends ProviderRefundApplierInterface, RefundInterface
{
}
