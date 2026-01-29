<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum Provider: string
{
    case STRIPE = 'stripe';
    case AMEX = 'amex';
    case ARC_PAYMENTS = 'arc_payments';
    case TOTAL_PROCESSING = 'total_processing';
    case PAYNT = 'paynt';
    case NET_BANX = 'net_banx';
    case AFFIRM = 'affirm';
    case YAPILY = 'yapily';
    case MANUAL = 'manual';

    public const self DEFAULT = self::STRIPE;

    /**
     * @return array<self>
     */
    public static function availableForRules(): array
    {
        return [
            self::STRIPE,
            self::AMEX,
            self::ARC_PAYMENTS,
            self::PAYNT,
            self::TOTAL_PROCESSING,
            self::NET_BANX,
            self::AFFIRM,
            self::YAPILY,
        ];
    }

    public function isManual(): bool
    {
        return $this === self::MANUAL;
    }

    public function isStripe(): bool
    {
        return $this === self::STRIPE;
    }

    public function isNetBanx(): bool
    {
        return $this === self::NET_BANX;
    }

    public function isAffirm(): bool
    {
        return $this === self::AFFIRM;
    }

    public function isAmex(): bool
    {
        return $this === self::AMEX;
    }

    public function isTotalProcessing(): bool
    {
        return $this === self::TOTAL_PROCESSING;
    }

    public function isPaynt(): bool
    {
        return $this === self::PAYNT;
    }

    public function isArcPayments(): bool
    {
        return $this === self::ARC_PAYMENTS;
    }

    public function isCardProvider(): bool
    {
        return $this->isStripe()
            || $this->isTotalProcessing()
            || $this->isPaynt()
            || $this->isNetBanx()
            || $this->isAmex()
            || $this->isArcPayments();
    }

    public function getName(): string
    {
        return match ($this) {
            self::STRIPE => 'Stripe',
            self::TOTAL_PROCESSING => 'Total Processing',
            self::AFFIRM => 'Affirm',
            self::NET_BANX => 'Net Banx',
            self::AMEX => 'Amex',
            self::PAYNT => 'Paynt',
            self::MANUAL => 'Manual',
            self::ARC_PAYMENTS => 'ARC Payments',
            self::YAPILY => 'Yapily GB',
        };
    }

    public function isActive(): bool
    {
        return match ($this) {
            self::NET_BANX => false,
            default => true,
        };
    }

    public function supportsTerminal(): bool
    {
        return match ($this) {
            self::STRIPE, self::PAYNT, self::AMEX => true,
            default => false,
        };
    }

    public function supportsCard(): bool
    {
        return match ($this) {
            self::STRIPE, self::TOTAL_PROCESSING, self::AMEX, self::PAYNT, self::ARC_PAYMENTS => true,
            default => false,
        };
    }

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (Provider $provider) => $provider->value, self::cases());
    }
}
