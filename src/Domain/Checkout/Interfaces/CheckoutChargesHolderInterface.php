<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Interfaces;

use App\Entity\CheckoutCharge;
use Doctrine\Common\Collections\Collection;

interface CheckoutChargesHolderInterface
{
    /**
     * @return Collection<int, CheckoutCharge>
     */
    public function getCharges(): Collection;
}
