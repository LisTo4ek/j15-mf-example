<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Customer\Builder;

use App\Domain\Customer\Builder\CustomerBuilder;
use App\Domain\Customer\Dto\CustomerDto;
use App\Entity\Customer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CustomerBuilderTest extends TestCase
{
    #[Test]
    public function createWillCreateNewCustomer(): void
    {
        $externalId = 'test_external_id';

        $dto = $this->createCustomerDto($externalId);

        $result = CustomerBuilder::create($dto);

        self::assertInstanceOf(CustomerBuilder::class, $result);
    }

    #[Test]
    public function getResultWillReturnBuiltCustomer(): void
    {
        $externalId = 'test_external_id';

        $dto = $this->createCustomerDto($externalId);

        $builder = CustomerBuilder::create($dto);

        $result = $builder->getResult();

        self::assertInstanceOf(Customer::class, $result);
        self::assertEquals($externalId, $result->getExternalId());
    }

    private function createCustomerDto(string $externalId): CustomerDto
    {
        return new CustomerDto($externalId);
    }
}
