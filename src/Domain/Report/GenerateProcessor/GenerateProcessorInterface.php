<?php

declare(strict_types=1);

namespace App\Domain\Report\GenerateProcessor;

use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportExceptionInterface;
use App\Entity\Enum\ReportType;
use App\Service\Export\Data\DataSourceInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag(GenerateProcessorInterface::TAG)]
interface GenerateProcessorInterface
{
    public const string TAG = 'app.report.generate_processor';

    public function getType(): ReportType;

    /**
     * @return class-string
     */
    public function getParametersDtoClass(): string;

    /**
     * @throws ReportExceptionInterface
     */
    public function generate(ParametersDtoInterface $parametersDto): DataSourceInterface;
}
