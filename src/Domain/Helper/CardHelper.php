<?php

declare(strict_types=1);

namespace App\Domain\Helper;

use App\Entity\Enum\CardBrand;

abstract class CardHelper
{
    private const REGEX_MASTERCARD = [
        '/^5[1-5][0-9]{14}$/',
        '/^2(22[1-9][0-9]{12}|2[3-9][0-9]{13}|[3-6][0-9]{14}|7[0-1][0-9]{13}|720[0-9]{12})$/',
    ];
    private const REGEX_VISA = [
        '/^4([0-9]{12}|[0-9]{15}|[0-9]{18})$/',
    ];
    private const REGEX_DISCOVER = [
        '/^6011[0-9]{12}$/',
        '/^64[4-9][0-9]{13}$/',
        '/^65[0-9]{14}$/',
        '/^622(12[6-9]|1[3-9][0-9]|[2-8][0-9][0-9]|91[0-9]|92[0-5])[0-9]{10}$/',
    ];
    private const REGEX_AMEX = [
        '/^3[47][0-9]{13}$/',
    ];
    private const REGEX_DINERS_CLUB = [
        '/^3(?:0[0-5]|[68][0-9])[0-9]{11}$/',
        '/^3(0[0-5]|[68]\d)\d{11}$/',
    ];
    private const REGEX_JCB = [
        '/^(?:2131|1800|35[0-9]{3})[0-9]{11}$/',
    ];
    private const REGEX_SWITCH = [
        '/^6759\d{12}(\d{2,3})?$/',
    ];
    private const REGEX_SOLO = [
        '/^6767\d{12}(\d{2,3})?$/',
    ];
    private const REGEX_DANKORT = [
        '/^5019\d{12}$/',
    ];
    private const REGEX_MAESTRO = [
        '/^(6759[0-9]{2})[0-9]{6,13}$/',
        '/^(50[0-9]{4})[0-9]{6,13}$/',
        '/^5[6-9][0-9]{10,17}$/',
        '/^6[0-9]{11,18}$/',
    ];
    private const REGEX_FORBRUGSFORENINGEN = [
        '/^600722\d{10}$/',
    ];
    private const REGEX_LASER = [
        '/^(6304|670[69]|6771)[0-9]{12,15}$/',
    ];
    private const REGEX_UNION_PAY = [
        '/^62[0-9]{14,17}$/',
    ];

    private const CREDIT_CARD_BRAND = [
        CardBrand::BRAND_VISA => self::REGEX_VISA,
        CardBrand::BRAND_MASTERCARD => self::REGEX_MASTERCARD,
        CardBrand::BRAND_DISCOVER => self::REGEX_DISCOVER,
        CardBrand::BRAND_AMEX => self::REGEX_AMEX,
        CardBrand::BRAND_DINERS_CLUB => self::REGEX_DINERS_CLUB,
        CardBrand::BRAND_JCB => self::REGEX_JCB,
        CardBrand::BRAND_SWITCH => self::REGEX_SWITCH,
        CardBrand::BRAND_SOLO => self::REGEX_SOLO,
        CardBrand::BRAND_DANKORT => self::REGEX_DANKORT,
        CardBrand::BRAND_UNION_PAY => self::REGEX_UNION_PAY,
        CardBrand::BRAND_MAESTRO => self::REGEX_MAESTRO,
        CardBrand::BRAND_FORBRUGSFORENINGEN => self::REGEX_FORBRUGSFORENINGEN,
        CardBrand::BRAND_LASER => self::REGEX_LASER,
    ];

    public static function recognizeBrand(string $number): CardBrand
    {
        foreach (self::CREDIT_CARD_BRAND as $code => $regexes) {
            foreach ($regexes as $regex) {
                if (\preg_match($regex, $number)) {
                    return CardBrand::from($code);
                }
            }
        }

        return CardBrand::UNKNOWN;
    }

    public static function getLast4Number(string $number): string
    {
        return \substr($number, -4, 4) ?: '';
    }
}
