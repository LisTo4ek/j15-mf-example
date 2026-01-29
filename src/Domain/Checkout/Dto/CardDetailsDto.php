<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;

final class CardDetailsDto
{
    public CardBrand $brand;
    public string $last4digits;

    private function __construct(
        public readonly string $cardholderName,
        public readonly string $cardNumber,
        public readonly string $cardExpMonth,
        public readonly string $cardExpYear,
        public readonly string $cardSecurityCode,
        public readonly CryptoProvider $cryptoProvider = CryptoProvider::PLAIN,
    ) {
    }

    public static function create(
        string $cardholderName,
        string $number,
        string $expMonth,
        string $expYear,
        string $cvv,
        CryptoProvider $cryptoProvider,
    ): self {
        return new self($cardholderName, $number, $expMonth, $expYear, $cvv, $cryptoProvider);
    }

    public function withCardBrand(CardBrand $brand): self
    {
        $new = clone $this;
        $new->brand = $brand;

        return $new;
    }

    public function withLast4Digits(string $last4Digits): self
    {
        $new = clone $this;
        $new->last4digits = $last4Digits;

        return $new;
    }
}
