<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class Amount
{
    #[Assert\NotNull]
    protected ?int $amount = null;

    #[Assert\NotBlank]
    protected ?string $currency = null;

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
