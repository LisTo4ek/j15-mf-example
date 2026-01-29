<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Service;

use App\Domain\Report\Service\ReportDownloadLinkGenerator;
use App\Entity\Report;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ReportDownloadLinkGeneratorTest extends TestCase
{
    #[Test]
    public function testGenerate(): void
    {
        $template = 'https://example.com/{code}/some-path';
        $report = $this->createMock(Report::class);
        $report->method('getCode')->willReturn('123AC');

        $generator = $this->createService($template);

        $link = $generator->generate($report);

        self::assertSame('https://example.com/123AC/some-path', $link);
    }

    public function createService(string $template): ReportDownloadLinkGenerator
    {
        return new ReportDownloadLinkGenerator($template);
    }
}
