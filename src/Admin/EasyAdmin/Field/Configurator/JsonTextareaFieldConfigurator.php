<?php

declare(strict_types=1);

namespace App\Admin\EasyAdmin\Field\Configurator;

use App\Admin\EasyAdmin\Field\JsonTextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldConfiguratorInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

final class JsonTextareaFieldConfigurator implements FieldConfiguratorInterface
{
    public function supports(FieldDto $field, EntityDto $entityDto): bool
    {
        return $field->getFieldFqcn() === JsonTextareaField::class;
    }

    /**
     * @throws \JsonException
     */
    public function configure(FieldDto $field, EntityDto $entityDto, AdminContext $context): void
    {
        $field->setFormTypeOptionIfNotSet('attr.rows', $field->getCustomOption(TextareaField::OPTION_NUM_OF_ROWS));
        $field->setFormTypeOptionIfNotSet('attr.data-ea-textarea-field', true);

        $value = $field->getValue();
        if ($value === null) {
            return;
        }

        if (!\is_array($value)) {
            throw new \InvalidArgumentException();
        }

        $value = \json_encode($value, \JSON_THROW_ON_ERROR);

        $field->setValue($value);

        $field->setFormattedValue($value);
    }
}
