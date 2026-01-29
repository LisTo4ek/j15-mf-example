<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;

abstract class AbstractFieldsConfigurator
{
    /** @var array<FieldInterface> */
    protected array $fields = [];

    final private function __construct()
    {
    }

    public static function create(): static
    {
        return new static();
    }

    /** @return array<FieldInterface> */
    public function getFields(): array
    {
        return $this->fields;
    }
}
