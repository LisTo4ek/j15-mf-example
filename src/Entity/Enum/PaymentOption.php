<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum PaymentOption: string
{
    case CARD = 'CARD';
    case CARD_TERMINAL = 'CARD_TERMINAL';
    case CARD_TOKEN = 'CARD_TOKEN';
    case CARD_TOKEN_TERMINAL = 'CARD_TOKEN_TERMINAL';
    case AFFIRM = 'AFFIRM';
    case POINTS = 'POINTS';
    case WIRE_TRANSFER = 'WIRE_TRANSFER';
    case VOUCHER = 'VOUCHER';
    case DISCOUNT = 'DISCOUNT';
    case PROMO_CODE = 'PROMO_CODE';
    case PAY_BY_BANK = 'PAY_BY_BANK';

    /**
     * @return array<self>
     */
    public static function availableForRules(): array
    {
        return [
            self::CARD,
            self::CARD_TERMINAL,
            self::AFFIRM,
            self::PAY_BY_BANK,
        ];
    }

    /**
     * @return array<string, self>
     */
    public static function getTitles(): array
    {
        $titles = [];
        foreach (self::cases() as $case) {
            $titles[$case->name] = $case;
        }

        return $titles;
    }

    public function isCard(): bool
    {
        return $this === self::CARD;
    }

    public function isCardTerminal(): bool
    {
        return $this === self::CARD_TERMINAL;
    }

    public function isCardToken(): bool
    {
        return $this === self::CARD_TOKEN;
    }

    public function isCardTokenTerminal(): bool
    {
        return $this === self::CARD_TOKEN_TERMINAL;
    }

    public function isAffirm(): bool
    {
        return $this === self::AFFIRM;
    }

    public function isPoints(): bool
    {
        return $this === self::POINTS;
    }

    public function isWireTransfer(): bool
    {
        return $this === self::WIRE_TRANSFER;
    }

    public function isVoucher(): bool
    {
        return $this === self::VOUCHER;
    }

    public function isPromoCode(): bool
    {
        return $this === self::PROMO_CODE;
    }

    public function isDiscount(): bool
    {
        return $this === self::DISCOUNT;
    }

    public function isPayByBank(): bool
    {
        return $this === self::PAY_BY_BANK;
    }

    // Aggregated types.

    public function anyNotTerminalCard(): bool
    {
        return $this->isCard() || $this->isCardToken();
    }

    public function anyTerminalCard(): bool
    {
        return $this->isCardTerminal() || $this->isCardTokenTerminal();
    }

    public function anyCardDetails(): bool
    {
        return $this->isCard() || $this->isCardTerminal();
    }

    public function anyCardTokenDetails(): bool
    {
        return $this->isCardToken() || $this->isCardTokenTerminal();
    }

    public function anyCard(): bool
    {
        return $this->anyNotTerminalCard() || $this->anyTerminalCard();
    }

    public function anyDiscount(): bool
    {
        return $this->isPoints() || $this->isVoucher() || $this->isDiscount() || $this->isPromoCode();
    }

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (PaymentOption $paymentOption) => $paymentOption->value, self::cases());
    }
}
