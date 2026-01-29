<?php

declare(strict_types=1);

namespace App\Domain\Customer\Builder;

use App\Domain\Customer\Dto\CustomerDto;
use App\Entity\Customer;

final readonly class CustomerBuilder
{
    private function __construct(
        private Customer $customer
    ) {
    }

    public static function create(CustomerDto $dto): self
    {
        $customer = new Customer(
            $dto->externalId
        );

        return new self($customer);
    }

    public function getResult(): Customer
    {
        return $this->customer;
    }
}
