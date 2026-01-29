<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture;

use App\Domain\Dto\CaptureResultDto;
use App\Entity\CheckoutCharge;

interface CaptureServiceInterface
{
    public function hasSupport(CheckoutCharge $charge): bool;

    public function capture(CheckoutCharge $charge, ?float $amount): CaptureResultDto;
}
