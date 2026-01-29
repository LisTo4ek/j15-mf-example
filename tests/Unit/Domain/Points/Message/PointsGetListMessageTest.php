<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Points\Message;

use App\Domain\Points\Message\PointsGetListMessage;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PointsGetListMessageTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewPointsGetListMessage(): void
    {
        $active = 1;
        $limit = 20;
        $offset = 2;
        $sortBy = 'minAmount';
        $sortDir = 1;

        $result = PointsGetListMessage::create(
            $active,
            $limit,
            $offset,
            $sortBy,
            $sortDir
        );

        self::assertInstanceOf(PointsGetListMessage::class, $result);
        self::assertEquals($active, $result->active);
        self::assertEquals($limit, $result->limit);
        self::assertEquals($offset, $result->offset);
        self::assertEquals($sortBy, $result->sortBy);
        self::assertEquals($sortDir, $result->sortDir);
    }
}
