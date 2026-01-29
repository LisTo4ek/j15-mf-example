<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Enum;

enum YapilyIsoStatus: string
{
    case AcceptedSettlementCompleted = 'ACSC';
    case AcceptedCreditSettlementCompleted = 'ACCC';
    case AcceptedCustomerProfile = 'ACCP';
    case AcceptedSettlementInProcess = 'ACSP';
    case AcceptedTechnicalValidation = 'ACTC';
    case AcceptedWithChange = 'ACWC';
    case AcceptedWithoutPosting = 'ACWP';
    case AcceptedFundsChecked = 'ACFC';
    case Received = 'RCVD';
    case PartiallyAccepted = 'PART';
    case PartiallyAcceptedTechnicalCorrect = 'PATC';
    case Pending = 'PDNG';
    case Rejected = 'RJCT';
    case Cancelled = 'CANC';
}
