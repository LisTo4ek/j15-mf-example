<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Builder;

use App\Domain\Report\Builder\ParameterDtoBuilder;
use App\Domain\Report\Builder\ReportBuilder;
use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportRuntimeException;
use App\Domain\Report\Exception\ReportSerializationException;
use App\Entity\Enum\ReportType;
use App\Entity\ReportUser;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ReportBuilderTest extends TestCase
{
    private ParameterDtoBuilder|MockObject|null $parameterDtoBuilder = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->parameterDtoBuilder = $this->createMock(ParameterDtoBuilder::class);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->parameterDtoBuilder = null;
    }

    /**
     * @throws ReportSerializationException
     * @throws ReportRuntimeException
     * @throws Exception
     */
    public function testBuild(): void
    {
        $type = ReportType::CHARGES;
        $user = new ReportUser('user-id', 'user-name', 'user-email');
        $parametersDto = $this->createMock(ParametersDtoInterface::class);
        $parameters = ['param1' => 'value1'];

        $this->parameterDtoBuilder
            ->expects(self::once())
            ->method('toArray')
            ->with($parametersDto)
            ->willReturn($parameters);

        $report = $this->createService()->build($type, $user, $parametersDto);

        self::assertSame($type, $report->getType());
        self::assertSame($user, $report->getUser());
        self::assertSame($parameters, $report->getParameters());
        self::assertGreaterThanOrEqual(40, \mb_strlen($report->getCode()));
    }

    private function createService(): ReportBuilder
    {
        return new ReportBuilder(
            $this->parameterDtoBuilder,
        );
    }
}
