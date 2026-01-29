<?php

declare(strict_types=1);

namespace App\Domain\Customer\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Domain\Customer\Processor\Event\CustomerCreatedEvent;
use App\Entity\Customer;

class CustomerProcessor extends AbstractProcessor
{
    public function create(Customer $customer): void
    {
        $this->manager->persist($customer);
        $this->manager->flush();

        $this->bus->dispatch(
            CustomerCreatedEvent::create($customer)
        );
    }
}
