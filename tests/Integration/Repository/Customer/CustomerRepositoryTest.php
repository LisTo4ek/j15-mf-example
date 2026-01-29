<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\Customer;

use App\Entity\Customer;
use App\Repository\Customer\CustomerRepository;
use App\Repository\Customer\Query\CustomerDoctrineMutator;
use App\Tests\DataFixtures\Customer\CustomerWithObjectIdExternalIdFixture;
use App\Tests\DataFixtures\Customer\CustomerWithUuidExternalIdFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class CustomerRepositoryTest extends FixtureAwareTestCase
{
    #[Test]
    public function buildMutatorWillReturnCustomerDoctrineMutator(): void
    {
        /** @var CustomerRepository $customerRepository */
        $customerRepository = $this->em->getRepository(Customer::class);

        $mutator = $customerRepository->buildMutator();

        self::assertInstanceOf(CustomerDoctrineMutator::class, $mutator);
    }

    #[Test]
    public function fetchWithExternalIdFilterWillReturnMatchedCustomers(): void
    {
        $this->addFixture(CustomerWithObjectIdExternalIdFixture::class);
        $this->addFixture(CustomerWithUuidExternalIdFixture::class);
        $this->executeFixtures();

        /** @var CustomerRepository $customerRepository */
        $customerRepository = $this->em->getRepository(Customer::class);

        $mutator = $customerRepository->buildMutator();
        $mutator->withExternalId(CustomerWithUuidExternalIdFixture::EXTERNAL_ID);

        $result = $customerRepository->fetch($mutator);

        self::assertCount(1, $result);

        $verifyCustomer = \reset($result);

        self::assertInstanceOf(Customer::class, $verifyCustomer);
        self::assertEquals(CustomerWithUuidExternalIdFixture::EXTERNAL_ID, $verifyCustomer->getExternalId());
    }

    #[Test]
    public function fetchOneWithExternalIdFilterWillReturnMatchedCustomer(): void
    {
        $this->addFixture(CustomerWithObjectIdExternalIdFixture::class);
        $this->addFixture(CustomerWithUuidExternalIdFixture::class);
        $this->executeFixtures();

        /** @var CustomerRepository $customerRepository */
        $customerRepository = $this->em->getRepository(Customer::class);

        $mutator = $customerRepository->buildMutator();
        $mutator->withExternalId(CustomerWithUuidExternalIdFixture::EXTERNAL_ID);

        $verifyCustomer = $customerRepository->fetchOne($mutator);

        self::assertInstanceOf(Customer::class, $verifyCustomer);
        self::assertEquals(CustomerWithUuidExternalIdFixture::EXTERNAL_ID, $verifyCustomer->getExternalId());
    }
}
