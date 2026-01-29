<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\NetBanx\Command;

use App\Provider\NetBanx\Command\FetchPaymentCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class FetchPaymentCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewFetchPaymentCommand(): void
    {
        $providerRefId = 'test_provider_ref_id';
        $startDate = new \DateTimeImmutable();
        $endDate = new \DateTimeImmutable();

        $result = FetchPaymentCommand::create(
            $providerRefId,
            $startDate,
            $endDate
        );

        self::assertInstanceOf(FetchPaymentCommand::class, $result);
        self::assertEquals($providerRefId, $result->providerRefId);
        self::assertEquals($startDate, $result->startDate);
        self::assertEquals($endDate, $result->endDate);
    }
}
