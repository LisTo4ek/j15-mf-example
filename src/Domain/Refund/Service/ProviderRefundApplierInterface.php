<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Entity\Enum\Provider;

interface ProviderRefundApplierInterface
{
    public function hasSupport(Provider $provider): bool;
}
