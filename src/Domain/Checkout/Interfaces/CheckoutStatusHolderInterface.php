<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Interfaces;

use App\Entity\Enum\CheckoutStatus;

interface CheckoutStatusHolderInterface
{
    public function getStatus(): CheckoutStatus;
}
