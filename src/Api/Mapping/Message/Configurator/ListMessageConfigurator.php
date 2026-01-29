<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message\Configurator;

use App\Api\Request\ApiListRequest;
use AutoMapperPlus\Configuration\MappingInterface;
use Symfony\Component\Serializer\NameConverter\CamelCaseToSnakeCaseNameConverter;

abstract class ListMessageConfigurator
{
    final private function __construct(
        protected readonly MappingInterface $mapping,
    ) {
    }

    public static function create(MappingInterface $mapping): static
    {
        return new static($mapping);
    }

    public function configureSortBy(): static
    {
        $this->mapping->forMember(
            'sortBy',
            function (ApiListRequest $apiRequest): string {
                $converter = new CamelCaseToSnakeCaseNameConverter();

                return \in_array(
                    $apiRequest->getSortBy(),
                    $this->getSortFields(),
                    true
                )
                    ? $converter->denormalize($apiRequest->getSortBy())
                    : 'createdAt';
            }
        );

        return $this;
    }

    public function configureSortDir(): static
    {
        $this->mapping->forMember(
            'sortDir',
            static function (ApiListRequest $apiRequest): bool {
                return $apiRequest->getSortDir() !== 0;
            }
        );

        return $this;
    }

    /** @return array<string> */
    abstract protected function getSortFields(): array;
}
