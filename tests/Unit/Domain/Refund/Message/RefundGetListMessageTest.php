<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Message;

use App\Domain\Refund\Message\RefundGetListMessage;
use App\Entity\Enum\RefundStatus;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RefundGetListMessageTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewRefundGetListMessage(): void
    {
        $limit = 20;
        $offset = 5;
        $sortBy = 'updatedAt';
        $sortDir = false;
        $ids = [Uuid::v4()->toRfc4122()];
        $statuses = [RefundStatus::PENDING, RefundStatus::CREATED];
        $dateFrom = new \DateTimeImmutable();
        $dateTo = new \DateTimeImmutable();
        $customerId = 'test_customer_id';
        $externalId = 'test_external_id';

        $result = RefundGetListMessage::create(
            $limit,
            $offset,
            $sortBy,
            $sortDir,
            $ids,
            $statuses,
            $dateFrom,
            $dateTo,
            $customerId,
            $externalId
        );

        self::assertInstanceOf(RefundGetListMessage::class, $result);
        self::assertEquals($limit, $result->limit);
        self::assertEquals($offset, $result->offset);
        self::assertEquals($sortBy, $result->sortBy);
        self::assertEquals($sortDir, $result->sortDir);
        self::assertEquals($ids, $result->ids);
        self::assertEquals($statuses, $result->statuses);
        self::assertEquals($dateFrom, $result->dateFrom);
        self::assertEquals($dateTo, $result->dateTo);
        self::assertEquals($customerId, $result->customerId);
        self::assertEquals($externalId, $result->externalId);
    }
}
