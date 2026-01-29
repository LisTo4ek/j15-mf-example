<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class ApiAffirmDetails
{
    #[Assert\NotBlank]
    protected string $orderId = '';

    #[Assert\NotBlank]
    protected string $checkoutId = '';

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getCheckoutId(): string
    {
        return $this->checkoutId;
    }
}
