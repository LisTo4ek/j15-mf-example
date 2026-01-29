<?php

declare(strict_types=1);

namespace App\Domain\Report\GenerateProcessor;

use App\Domain\Report\Builder\ParameterDtoBuilder;
use App\Domain\Report\Exception\ReportExceptionInterface;
use App\Domain\Report\Exception\ReportLogicException;
use App\Domain\Report\Exception\ReportSerializationException;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Service\Export\Data\DataSourceInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class GenerateProcessorRegistry
{
    /**
     * @var array<GenerateProcessorInterface>
     */
    private array $processors;

    /** @param array<GenerateProcessorInterface> $processors */
    public function __construct(
        #[AutowireIterator(GenerateProcessorInterface::TAG)]
        iterable $processors,
        private readonly ParameterDtoBuilder $parameterDtoBuilder,
    ) {
        foreach ($processors as $processor) {
            $this->processors[$processor->getType()->value] = $processor;
        }
    }

    /**
     * @throws ReportLogicException
     */
    public function getParametersDtoClass(ReportType $type): string
    {
        return $this->getProcessor($type)->getParametersDtoClass();
    }

    /**
     * @throws ReportLogicException
     * @throws ReportSerializationException
     * @throws ReportExceptionInterface
     */
    public function generate(Report $report): DataSourceInterface
    {
        $processor = $this->getProcessor($report->getType());

        $parametersDto = $this->parameterDtoBuilder->build(
            $report->getParameters(),
            $processor->getParametersDtoClass(),
        );

        return $processor->generate($parametersDto);
    }

    /**
     * @throws ReportLogicException
     */
    private function getProcessor(ReportType $type): GenerateProcessorInterface
    {
        $processor = $this->processors[$type->value] ?? null;
        if (!$processor) {
            throw new ReportLogicException('No processor found for report');
        }

        return $processor;
    }
}
