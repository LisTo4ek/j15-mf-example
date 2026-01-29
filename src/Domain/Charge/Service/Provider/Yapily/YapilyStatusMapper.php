<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Yapily;

use App\Entity\Enum\TransactionStatus;
use App\Provider\Yapily\Enum\YapilyIsoStatus;
use App\Provider\Yapily\Enum\YapilyStatus;

class YapilyStatusMapper
{
    /**
     * @var array<YapilyStatus>
     */
    private static array $errorStatuses = [
        YapilyStatus::DECLINED,
        YapilyStatus::FAILED,
        YapilyStatus::NOT_FOUND,
    ];

    /**
     * @var array<YapilyIsoStatus>
     */
    private static array $errorIsoStatuses = [
        YapilyIsoStatus::Rejected,
        YapilyIsoStatus::Cancelled,
    ];

    /**
     * @var array<YapilyStatus>
     */
    private static array $okStatuses = [
        YapilyStatus::COMPLETED,
    ];

    /**
     * @var array<YapilyIsoStatus>
     */
    private static array $okIsoStatuses = [
        YapilyIsoStatus::AcceptedSettlementCompleted,
        YapilyIsoStatus::AcceptedCreditSettlementCompleted,
        YapilyIsoStatus::AcceptedWithoutPosting,
    ];

    public function matchStatus(
        ?YapilyStatus $status,
        ?YapilyIsoStatus $isoStatus,
    ): TransactionStatus {
        if ($status === null) {
            return TransactionStatus::INCOMPLETE;
        }

        if (self::isFailed($status, $isoStatus)) {
            return TransactionStatus::FAILED;
        }

        if (self::isOk($status, $isoStatus)) {
            return TransactionStatus::SUCCESS;
        }

        return TransactionStatus::PENDING;
    }

    private static function isFailed(
        ?YapilyStatus $status,
        ?YapilyIsoStatus $isoStatus,
    ): bool {
        return \in_array($status, self::$errorStatuses, true)
            || \in_array($isoStatus, self::$errorIsoStatuses, true);
    }

    private static function isOk(
        ?YapilyStatus $status,
        ?YapilyIsoStatus $isoStatus,
    ): bool {
        return \in_array($status, self::$okStatuses, true)
            && \in_array($isoStatus, self::$okIsoStatuses, true);
    }
}
