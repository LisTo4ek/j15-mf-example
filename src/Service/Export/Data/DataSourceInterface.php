<?php

declare(strict_types=1);

namespace App\Service\Export\Data;

interface DataSourceInterface
{
    /**
     * @return array<string|int|float>
     */
    public function header(): array;

    /**
     * @return array<string|int|float>
     */
    public function footer(): array;

    /**
     * @return array<array<string|int|float>|object|mixed>
     */
    public function batch(int $offset, int $size): iterable;

    /**
     * @param array<string|int|float>|object|mixed $row
     *
     * @return array<string|int|float>
     */
    public function decorate(mixed $row): array;
}
