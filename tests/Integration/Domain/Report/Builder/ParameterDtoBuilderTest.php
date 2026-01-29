<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Report\Builder;

use App\Domain\Charge\Dto\FilterDto;
use App\Domain\Charge\Dto\SortingDto;
use App\Domain\Charge\Enum\ChargeListSortByEnum;
use App\Domain\Report\Builder\ParameterDtoBuilder;
use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportLogicException;
use App\Domain\Report\Exception\ReportSerializationException;
use App\Domain\Report\Types\Charges\ParametersDto as ChargesParametersDto;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Tests\Integration\Domain\Report\Parameters\Charges;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ParameterDtoBuilderTest extends KernelTestCase
{
    private ?ParameterDtoBuilder $builder = null;

    protected function setUp(): void
    {
        parent::setUp();
        self::bootKernel();
        $container = self::getContainer();
        $this->builder = $container->get(ParameterDtoBuilder::class);
    }

    protected function tearDown(): void
    {
        $this->builder = null;
        parent::tearDown();
    }

    /**
     * @throws ReportSerializationException
     */
    #[DataProvider('provideParameters')]
    public function testToArray(
        ParametersDtoInterface $parameters,
        array $expected,
    ): void {
        $result = $this->builder->toArray($parameters);

        self::assertEquals($expected, $result);
    }

    /**
     * @throws ReportSerializationException
     * @throws ReportLogicException
     */
    #[DataProvider('provideParameters')]
    public function testBuild(
        ParametersDtoInterface $parameters,
        array $data,
    ): void {
        $dto = $this->builder->build($data, $parameters::class);
        $resultData = $this->builder->toArray($dto);
        $expectedData = $this->builder->toArray($parameters);

        self::assertEquals($expectedData, $resultData);
    }

    /**
     * @throws \DateMalformedStringException
     */
    public static function provideParameters(): iterable
    {
        $data = Charges::full();

        yield 'Charges full' => [
            new ChargesParametersDto(
                self::dataToFilter($data['filter']),
                self::dataToSorting($data['sorting']),
            ),
            $data,
        ];

        $data = Charges::empty();

        yield 'Charges empty' => [
            new ChargesParametersDto(
                self::dataToFilter($data['filter']),
                self::dataToSorting($data['sorting']),
            ),
            $data,
        ];
    }

    /**
     * @throws \DateMalformedStringException
     */
    private static function dataToFilter(array $data): FilterDto
    {
        return new FilterDto(
            $data['chargeId'] ?? null,
            $data['checkoutId'] ?? null,
            $data['merchantId'] ?? null,
            $data['tripId'] ?? null,
            $data['providerRefId'] ?? null,
            $data['createdFrom'] ? new \DateTimeImmutable($data['createdFrom']) : null,
            $data['createdTo'] ? new \DateTimeImmutable($data['createdTo']) : null,
            $data['updatedFrom'] ? new \DateTimeImmutable($data['updatedFrom']) : null,
            $data['updatedTo'] ? new \DateTimeImmutable($data['updatedTo']) : null,
            $data['chargeTypes']
                ? \array_map(fn($v) => CheckoutChargeType::from($v), $data['chargeTypes'])
                : null,
            $data['chargeStatuses']
                ? \array_map(fn($v) => CheckoutChargeStatus::from($v), $data['chargeStatuses'])
                : null,
            $data['providers']
                ? \array_map(fn($v) => Provider::from($v), $data['providers'])
                : null,
            $data['paymentOptions']
                ? \array_map(fn($v) => PaymentOption::from($v), $data['paymentOptions'])
                : null,
            $data['currencies']
                ? \array_map(fn($v) => Currency::from($v), $data['currencies'])
                : null,
            $data['amountFrom'] ?? null,
            $data['amountTo'] ?? null,
        );
    }

    private static function dataToSorting(array $data): SortingDto
    {
        return new SortingDto(
            ChargeListSortByEnum::tryFrom($data['sortBy']) ?? ChargeListSortByEnum::ID,
            $data['sortDir'] ?? true,
        );
    }
}
