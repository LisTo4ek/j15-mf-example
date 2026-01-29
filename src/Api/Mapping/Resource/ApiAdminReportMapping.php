<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Response\Resource\Admin\ApiAdminReport;
use App\Entity\Report;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiAdminReportMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromReport($config);
    }

    private function fromReport(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(Report::class, ApiAdminReport::class)
            ->forMember(
                'id',
                Operation::mapFrom(
                    static fn(Report $report): int => $report->getId() ?? 0
                )
            )
            ->forMember(
                'type',
                Operation::mapFrom(
                    static fn(Report $report): string => $report->getType()->value
                )
            )
            ->forMember(
                'status',
                Operation::mapFrom(
                    static fn(Report $report): string => $report->getStatus()->value
                )
            );
    }
}
