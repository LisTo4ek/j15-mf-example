<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Interfaces;

use App\Entity\CheckoutPayment;
use Doctrine\Common\Collections\Collection;

interface CheckoutPaymentsHolderInterface
{
    /**
     * @return Collection<int, CheckoutPayment>
     */
    public function getPayments(): Collection;
}
