<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Entity\Refund;

interface RefundInterface
{
    public function apply(Refund $refund): ?ProviderRefundedDto;
}
