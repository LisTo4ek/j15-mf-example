<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CardBrand: string
{
    case UNKNOWN = '';
    case VISA = self::BRAND_VISA;
    case MASTERCARD = self::BRAND_MASTERCARD;
    case DISCOVER = self::BRAND_DISCOVER;
    case AMEX = self::BRAND_AMEX;
    case DINERS_CLUB = self::BRAND_DINERS_CLUB;
    case JCB = self::BRAND_JCB;
    case SWITCH = self::BRAND_SWITCH;
    case SOLO = self::BRAND_SOLO;
    case DANKORT = self::BRAND_DANKORT;
    case MAESTRO = self::BRAND_MAESTRO;
    case FORBRUGSFORENINGEN = self::BRAND_FORBRUGSFORENINGEN;
    case LASER = self::BRAND_LASER;
    case UNION_PAY = self::BRAND_UNION_PAY;

    public const string BRAND_VISA = 'VI';
    public const string BRAND_MASTERCARD = 'CA';
    public const string BRAND_DISCOVER = 'DS';
    public const string BRAND_AMEX = 'AX';
    public const string BRAND_DINERS_CLUB = 'DI';
    public const string BRAND_JCB = 'jcb';
    public const string BRAND_SWITCH = 'switch';
    public const string BRAND_SOLO = 'solo';
    public const string BRAND_DANKORT = 'dankort';
    public const string BRAND_MAESTRO = 'maestro';
    public const string BRAND_FORBRUGSFORENINGEN = 'forbrugsforeningen';
    public const string BRAND_LASER = 'laser';
    public const string BRAND_UNION_PAY = 'union_pay';

    public function isAmex(): bool
    {
        return $this === self::AMEX;
    }

    public function isDiscover(): bool
    {
        return $this === self::DISCOVER;
    }

    public function isVisa(): bool
    {
        return $this === self::VISA;
    }
}
