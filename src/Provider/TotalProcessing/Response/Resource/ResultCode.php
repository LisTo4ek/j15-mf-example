<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

abstract class ResultCode
{
    public const SUCCESSFULLY_PROCESSED_TRANSACTIONS_MASK = '/^(000\.000\.|000\.100\.1|000\.[36])/';
    public const TRANSACTIONS_SHOULD_BE_MANUALLY_REVIEWED = '/^(000\.400\.0[^3]|000\.400\.[0-1]{2}0)/';
    public const PENDING_TRANSACTIONS = '/^(000\.200)/';
    public const REJECTED_TRANSACTIONS = '/^(000\.400\.[1][0-9][1-9]|000\.400\.2)/';
    public const REJECTIONS_BY_EXTERNAL_BANK = '/^(800\.[17]00|800\.800\.[123])/';
    public const REJECTIONS_DUE_COMMUNICATION_ERRORS = '/^(900\.[1234]00|000\.400\.030)/';
    public const REJECTIONS_DUE_SYSTEM_ERRORS = '/^(800\.[56]|999\.|600\.1|800\.800\.[84])/';
    public const REJECTIONS_DUE_ERROR_ASYNCHRONOUS_WORKFLOW = '/^(100\.39[765])/';
    public const REJECTIONS_DUE_CHECKS_EXTERNAL_RISK_SYSTEMS
        = '/^(100\.400\.[0-3]|100\.38|100\.370\.100|100\.370\.11)/';
    public const SOFT_DECLINES = '/^(300\.100\.100)/';
}
