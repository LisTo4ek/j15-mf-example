<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Void;

use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;

interface VoidServiceInterface
{
    public function hasSupport(CheckoutCharge $charge): bool;

    public function void(CheckoutCharge $charge): ?VoidResultDto;
}
