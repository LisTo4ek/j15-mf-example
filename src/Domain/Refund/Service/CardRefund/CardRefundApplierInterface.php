<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\CardRefund;

use App\Domain\Refund\Service\ProviderRefundApplierInterface;
use App\Domain\Refund\Service\RefundInterface;

interface CardRefundApplierInterface extends ProviderRefundApplierInterface, RefundInterface
{
}
