<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

final class AmexTransaction
{
    #[Assert\PositiveOrZero]
    protected float $amount = -1.0;

    protected string $authenticationStatus = '';

    protected string $currency = '';

    #[Assert\NotBlank]
    protected string $id = '';

    protected string $type = '';

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getAuthenticationStatus(): string
    {
        return $this->authenticationStatus;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
