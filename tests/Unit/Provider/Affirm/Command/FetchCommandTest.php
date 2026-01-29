<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Affirm\Command;

use App\Provider\Affirm\Command\FetchCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class FetchCommandTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewFetchCommand(): void
    {
        $transactionId = 'test_transaction_id';

        $command = FetchCommand::create($transactionId);

        self::assertInstanceOf(FetchCommand::class, $command);
        self::assertEquals($transactionId, $command->transactionId);
    }
}
