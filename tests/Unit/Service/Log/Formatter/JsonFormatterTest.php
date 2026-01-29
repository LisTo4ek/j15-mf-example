<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Log\Formatter;

use App\Service\Log\Dto\LogMessage;
use App\Service\Log\Formatter\JsonFormatter;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class JsonFormatterTest extends TestCase
{
    #[Test]
    public function testFormatBodyWhenJsonWillReturnArray(): void
    {
        $formatter = $this->createService();
        $message = new LogMessage([], '{"foo": "bar"}');

        $result = $formatter->formatBody($message);

        self::assertSame(['foo' => 'bar'], $result);
    }

    #[Test]
    public function testFormatBodyWhenNotJsonWillReturnString(): void
    {
        $body = '<xml>something</xml>';

        $formatter = $this->createService();
        $message = new LogMessage([], $body);

        $result = $formatter->formatBody($message);

        self::assertSame($body, $result);
    }

    private function createService(): JsonFormatter
    {
        return new JsonFormatter();
    }
}
