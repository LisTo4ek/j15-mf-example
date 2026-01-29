<?php

declare(strict_types=1);

namespace App\Provider\Tp\Service;

abstract class TpResultCodeService
{
    private const string SUCCESSFULLY_PROCESSED = '/^(000\.000\.|000\.100\.1|000\.[36])/';
    private const string SHOULD_BE_MANUALLY_REVIEWED = '/^(000\.400\.0[^3]|000\.400\.[0-1]{2}0)/';
    private const string PENDING = '/^(000\.200)/';
    private const string REJECTED = '/^(000\.400\.[1][0-9][1-9]|000\.400\.2)/';
    private const string REJECTED_BY_EXTERNAL_BANK = '/^(800\.[17]00|800\.800\.[123])/';
    private const string REJECTED_DUE_COMMUNICATION_ERRORS = '/^(900\.[1234]00|000\.400\.030)/';
    private const string REJECTED_DUE_SYSTEM_ERRORS = '/^(800\.[56]|999\.|600\.1|800\.800\.[84])/';
    private const string REJECTED_DUE_ERROR_ASYNCHRONOUS_WORKFLOW = '/^(100\.39[765])/';
    private const string REJECTED_DUE_CHECKS_EXTERNAL_RISK_SYSTEMS
        = '/^(100\.400\.[0-3]|100\.38|100\.370\.100|100\.370\.11)/';
    private const string REJECTED_DUE_ADDRESS_VALIDATION = '/^(800\.400\.1)/';
    private const string REJECTED_DUE_INVALID_ADDRESS = '/^(100\.800)/';
    private const string REJECTED_DUE_3DS = '/^(800\.400\.2|100\.390)/';
    private const string REJECTED_DUE_BLACKLIST = '/^(800\.[32])/';
    private const string REJECTED_DUE_RISK = '/^(800\.1[123456]0)/';
    private const string REJECTED_DUE_VALIDATION = '/^(600\.[23]|500\.[12]|800\.121)/';
    private const string REJECTED_DUE_REG_VALIDATION = '/^(100\.[13]50)/';
    private const string REJECTED_DUE_JOB_VALIDATION = '/^(100\.250|100\.360)/';
    private const string REJECTED_DUE_REF_VALIDATION = '/^(700\.[1345][05]0)/';
    private const string REJECTED_DUE_FORMAT_VALIDATION = '/^(200\.[123]|100\.[53][07]|800\.900|100\.[69]00\.500)/';
    private const string REJECTED_DUE_CONTACT_VALIDATION = '/^(100\.700|100\.900\.[123467890][00-99])/';
    private const string REJECTED_DUE_ACCOUNT_VALIDATION = '/^(100\.100|100.2[01])/';
    private const string REJECTED_DUE_AMOUNT_VALIDATION = '/^(100\.55)/';
    private const string REJECTED_DUE_RISK_MANAGEMENT = '/^(100\.380\.[23]|100\.380\.101)/';
    private const string SOFT_DECLINES = '/^(300\.100\.100)/';

    private const array FAILED = [
        self::REJECTED,
        self::REJECTED_BY_EXTERNAL_BANK,
        self::REJECTED_DUE_COMMUNICATION_ERRORS,
        self::REJECTED_DUE_SYSTEM_ERRORS,
        self::REJECTED_DUE_ERROR_ASYNCHRONOUS_WORKFLOW,
        self::REJECTED_DUE_CHECKS_EXTERNAL_RISK_SYSTEMS,
        self::REJECTED_DUE_ADDRESS_VALIDATION,
        self::REJECTED_DUE_INVALID_ADDRESS,
        self::REJECTED_DUE_3DS,
        self::REJECTED_DUE_BLACKLIST,
        self::REJECTED_DUE_RISK,
        self::REJECTED_DUE_VALIDATION,
        self::REJECTED_DUE_REG_VALIDATION,
        self::REJECTED_DUE_JOB_VALIDATION,
        self::REJECTED_DUE_REF_VALIDATION,
        self::REJECTED_DUE_FORMAT_VALIDATION,
        self::REJECTED_DUE_CONTACT_VALIDATION,
        self::REJECTED_DUE_ACCOUNT_VALIDATION,
        self::REJECTED_DUE_AMOUNT_VALIDATION,
        self::REJECTED_DUE_RISK_MANAGEMENT,
        self::SOFT_DECLINES,
    ];

    public static function isSuccess(string $code): bool
    {
        return \preg_match(self::SUCCESSFULLY_PROCESSED, $code) === 1;
    }

    public static function isManualReview(string $code): bool
    {
        return \preg_match(self::SHOULD_BE_MANUALLY_REVIEWED, $code) === 1;
    }

    public static function isPending(string $code): bool
    {
        return \preg_match(self::PENDING, $code) === 1;
    }

    public static function isFailed(string $code): bool
    {
        foreach (self::FAILED as $pattern) {
            if (\preg_match($pattern, $code) === 1) {
                return true;
            }
        }

        return false;
    }
}
