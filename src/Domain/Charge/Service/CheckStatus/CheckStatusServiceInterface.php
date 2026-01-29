<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus;

use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;

interface CheckStatusServiceInterface
{
    public function hasSupport(CheckoutCharge $charge): bool;

    /**
     * Return NULL in case of unsupported charge or manual check required.
     */
    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto;
}
