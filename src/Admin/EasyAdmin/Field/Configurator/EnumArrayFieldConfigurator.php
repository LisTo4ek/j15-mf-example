<?php

declare(strict_types=1);

namespace App\Admin\EasyAdmin\Field\Configurator;

use App\Admin\EasyAdmin\Field\EnumArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldConfiguratorInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;

final class EnumArrayFieldConfigurator implements FieldConfiguratorInterface
{
    public function supports(FieldDto $field, EntityDto $entityDto): bool
    {
        return $field->getFieldFqcn() === EnumArrayField::class;
    }

    public function configure(FieldDto $field, EntityDto $entityDto, AdminContext $context): void
    {
        $value = $field->getValue();
        if ($value === null) {
            return;
        }

        if (!\is_array($value)) {
            throw new \InvalidArgumentException();
        }

        $formattedArray = \array_map(static function ($item) {
            return $item instanceof \BackedEnum ? $item->value : (string) $item;
        }, $value);

        $formattedValue = \implode(',', $formattedArray);

        $field->setFormattedValue($formattedValue);
    }
}
