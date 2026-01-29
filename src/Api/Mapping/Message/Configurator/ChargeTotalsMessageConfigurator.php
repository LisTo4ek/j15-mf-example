<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message\Configurator;

use App\Domain\Charge\Dto\FilterDto;
use AutoMapperPlus\Configuration\MappingInterface;
use AutoMapperPlus\MappingOperation\Operation;

final readonly class ChargeTotalsMessageConfigurator
{
    private function __construct(
        protected MappingInterface $mapping,
    ) {
    }

    public static function create(MappingInterface $mapping): self
    {
        return new self($mapping);
    }

    public function configureFilter(): self
    {
        $this->mapping->forMember(
            'filter',
            Operation::mapTo(FilterDto::class),
        );

        return $this;
    }
}
