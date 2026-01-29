<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CheckoutChargeType: string
{
    case VERIFICATION = 'VERIFICATION';
    case CARD_VALIDATION = 'CARD_VALIDATION';
    case PAYMENT = 'PAYMENT';

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (self $status) => $status->value, self::cases());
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

    public function isVerification(): bool
    {
        return $this === self::VERIFICATION;
    }

    public function isCardValidation(): bool
    {
        return $this === self::CARD_VALIDATION;
    }

    public function isPayment(): bool
    {
        return $this === self::PAYMENT;
    }

    public function isPaymentOrCardValidation(): bool
    {
        return $this->isPayment() || $this->isCardValidation();
    }
}
