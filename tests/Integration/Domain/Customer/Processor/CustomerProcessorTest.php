<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Customer\Processor;

use App\Domain\Customer\Processor\CustomerProcessor;
use App\Entity\Customer;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class CustomerProcessorTest extends FixtureAwareTestCase
{
    private ?CustomerProcessor $processor = null;

    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->processor = $container->get(CustomerProcessor::class);
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->processor = null;
    }

    #[Test]
    public function createWillCreateNewCustomer(): void
    {
        $externalId = 'test_external_id';

        $customerRepository = $this->em->getRepository(Customer::class);

        $customer = $customerRepository->findOneBy(['externalId' => $externalId]);

        if (!empty($customer)) {
            self::fail('Customer already exists');
        }

        $customer = new Customer($externalId);

        $this->processor->create($customer);

        $verifyCustomer = $customerRepository->findOneBy(['externalId' => $externalId]);

        self::assertInstanceOf(Customer::class, $verifyCustomer);
        self::assertEquals($externalId, $verifyCustomer->getExternalId());
    }
}
