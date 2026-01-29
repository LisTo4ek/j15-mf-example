<?php

declare(strict_types=1);

namespace App\Domain\Report\Builder;

use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportRuntimeException;
use App\Domain\Report\Exception\ReportSerializationException;
use App\Domain\Report\Service\ReportCodeGenerator;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use Random\RandomException;

readonly class ReportBuilder
{
    public function __construct(
        private ParameterDtoBuilder $parameterDtoBuilder,
    ) {
    }

    /**
     * @throws ReportSerializationException
     * @throws ReportRuntimeException
     */
    public function build(
        ReportType $type,
        ReportUser $user,
        ParametersDtoInterface $parametersDto,
    ): Report {
        try {
            $code = ReportCodeGenerator::generate();
        } catch (RandomException $e) {
            throw new ReportRuntimeException('Error while generating report code', previous: $e);
        }

        return new Report(
            code: $code,
            type: $type,
            user: $user,
            parameters: $this->parameterDtoBuilder->toArray($parametersDto),
        );
    }
}
