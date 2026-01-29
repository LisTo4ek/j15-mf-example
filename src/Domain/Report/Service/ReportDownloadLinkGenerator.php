<?php

declare(strict_types=1);

namespace App\Domain\Report\Service;

use App\Entity\Report;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class ReportDownloadLinkGenerator
{
    public function __construct(
        #[Autowire(env: 'string:REPORTS_DOWNLOAD_LINK')]
        private readonly string $linkTemplate,
    ) {
    }

    public function generate(Report $report): string
    {
        return \str_replace('{code}', $report->getCode(), $this->linkTemplate);
    }
}
