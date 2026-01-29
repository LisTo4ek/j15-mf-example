<?php

declare(strict_types=1);

namespace App\Domain\Report\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Entity\Report;

class ReportProcessor extends AbstractProcessor
{
    public function create(Report $report): void
    {
        $this->manager->persist($report);
        $this->manager->flush();
    }

    public function generateStart(Report $report): void
    {
        $report->start();
        $this->manager->flush();
    }

    public function generateFinish(Report $report): void
    {
        $report->generated();
        $this->manager->flush();
    }

    public function fail(Report $report, string $description): void
    {
        $description = \mb_substr($description, 0, 255);
        $report->fail($description);
        $this->manager->flush();
    }

    public function linkSent(Report $report, string $link): void
    {
        $report->linkSent($link);
        $this->manager->flush();
    }

    public function downloaded(Report $report): void
    {
        $report->downloaded();
        $this->manager->flush();
    }
}
