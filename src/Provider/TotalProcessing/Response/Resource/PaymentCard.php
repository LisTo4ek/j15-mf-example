<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class PaymentCard
{
    #[Assert\NotBlank]
    protected string $bin = '';

    #[Assert\NotBlank]
    protected string $last4Digits = '';

    #[Assert\NotBlank]
    protected string $holder = '';

    #[Assert\NotBlank]
    protected string $expiryMonth = '';

    #[Assert\NotBlank]
    protected string $expiryYear = '';

    public function getBin(): string
    {
        return $this->bin;
    }

    public function getLast4Digits(): string
    {
        return $this->last4Digits;
    }

    public function getHolder(): string
    {
        return $this->holder;
    }

    public function getExpiryMonth(): string
    {
        return $this->expiryMonth;
    }

    public function getExpiryYear(): string
    {
        return $this->expiryYear;
    }
}
