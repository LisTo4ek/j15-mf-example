<?php

declare(strict_types=1);

namespace App\Domain\Report\Types\Charges;

use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportExceptionInterface;
use App\Domain\Report\Exception\ReportLogicException;
use App\Domain\Report\GenerateProcessor\GenerateProcessorInterface;
use App\Entity\Enum\ReportType;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Export\Data\DataSourceInterface;

class GenerateProcessor implements GenerateProcessorInterface
{
    public function __construct(
        private readonly CheckoutChargeRepository $repository,
    ) {
    }

    public function getType(): ReportType
    {
        return ReportType::CHARGES;
    }

    public function getParametersDtoClass(): string
    {
        return ParametersDto::class;
    }

    /**
     * @throws ReportExceptionInterface
     */
    public function generate(ParametersDtoInterface $parametersDto): DataSourceInterface
    {
        if (!$parametersDto instanceof ParametersDto) {
            throw new ReportLogicException('Invalid parameters dto');
        }

        return new DataSource(
            $this->repository,
            $parametersDto->filter,
            $parametersDto->sorting,
        );
    }
}
