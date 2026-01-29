<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Void\Dto;

use App\Domain\Dto\VoidResultDto;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class VoidResultDtoTest extends TestCase
{
    #[Test]
    public function testFail(): void
    {
        $amount = 101.20;
        $reason = 'some_decline_reason';

        $dto = VoidResultDto::fail($amount, $reason);

        self::assertInstanceOf(VoidResultDto::class, $dto);
        self::assertCount(1, $dto->transactions);
        self::assertNull($dto->threeDSecureStatus);
        self::assertNull($dto->nextStep);
        self::assertFalse($dto->notFound);
        self::assertSame(TransactionType::VOID, $dto->transactions[0]->type);
        self::assertSame(TransactionStatus::FAILED, $dto->transactions[0]->status);
        self::assertSame($amount, $dto->transactions[0]->amount);
        self::assertSame($reason, $dto->transactions[0]->declineReason);
    }
}
