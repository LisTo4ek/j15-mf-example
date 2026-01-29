<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

interface AmexPaymentInterface
{
    public function getTransaction(): ?AmexTransaction;

    public function getResult(): string;

    public function getCreatedAt(): \DateTimeImmutable;
}
