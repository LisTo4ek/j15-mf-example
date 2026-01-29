<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Provider\Yapily;

use App\Domain\Charge\Service\Provider\Yapily\YapilyStatusMapper;
use App\Entity\Enum\TransactionStatus;
use App\Provider\Yapily\Enum\YapilyIsoStatus;
use App\Provider\Yapily\Enum\YapilyStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class YapilyStatusMapperTest extends TestCase
{
    #[Test]
    #[DataProvider('provideMatchStatus')]
    public function testMatchStatus(
        ?YapilyStatus $status,
        ?YapilyIsoStatus $isoStatus,
        TransactionStatus $expectedStatus,
    ): void {
        $service = $this->createService();

        $status = $service->matchStatus($status, $isoStatus);
        self::assertSame($expectedStatus, $status);
    }

    /**
     * @return iterable<array{?YapilyStatus, ?YapilyIsoStatus, TransactionStatus}>
     */
    public static function provideMatchStatus(): iterable
    {
        /**
         * @var array<YapilyStatus> $errorStatuses
         */
        $errorStatuses = [
            YapilyStatus::DECLINED,
            YapilyStatus::FAILED,
            YapilyStatus::NOT_FOUND,
        ];

        /**
         * @var array<YapilyStatus> $okStatuses
         */
        $okStatuses = [
            YapilyStatus::COMPLETED,
        ];

        /**
         * @var array<YapilyIsoStatus> $errorIsoStatuses
         */
        $errorIsoStatuses = [
            YapilyIsoStatus::Rejected,
            YapilyIsoStatus::Cancelled,
        ];

        /**
         * @var array<YapilyIsoStatus> $okIsoStatuses
         */
        $okIsoStatuses = [
            YapilyIsoStatus::AcceptedSettlementCompleted,
            YapilyIsoStatus::AcceptedCreditSettlementCompleted,
            YapilyIsoStatus::AcceptedWithoutPosting,
        ];

        foreach (YapilyIsoStatus::cases() as $isoStatus) {
            yield 'Incomplete with ' . $isoStatus->value => [
                null,
                $isoStatus,
                TransactionStatus::INCOMPLETE,
            ];
        }

        foreach (YapilyStatus::cases() as $status) {
            foreach (YapilyIsoStatus::cases() as $isoStatus) {
                $transactionStatus = match (true) {
                    \in_array($status, $errorStatuses, true) || \in_array(
                        $isoStatus,
                        $errorIsoStatuses,
                        true
                    ) => TransactionStatus::FAILED,

                    \in_array($status, $okStatuses, true) && \in_array(
                        $isoStatus,
                        $okIsoStatuses,
                        true
                    ) => TransactionStatus::SUCCESS,

                    default => TransactionStatus::PENDING,
                };

                yield 'With ' . $status->value . ':' . $isoStatus->value => [
                    $status,
                    $isoStatus,
                    $transactionStatus,
                ];
            }
        }
    }

    private function createService(): YapilyStatusMapper
    {
        return new YapilyStatusMapper();
    }
}
