<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use App\Entity\Enum\SettingsType;
use App\Entity\Settings;
use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;

class SettingsFieldsConfigurator extends AbstractFieldsConfigurator
{
    public function configureNameField(): self
    {
        $this->fields[] = EAField\TextField::new('name')
            ->setColumns(6)
            ->setRequired(false)
            ->setDisabled();

        return $this;
    }

    public function configureTypeField(): self
    {
        $this->fields[] = EAField\ChoiceField::new('type')
            ->setChoices(SettingsType::cases())
            ->formatValue(static fn($_, Settings $entity): string => $entity->getType()->value)
            ->setRequired(false)
            ->setDisabled();

        return $this;
    }

    public function configureValueField(): self
    {
        $this->fields[] = EAField\TextField::new('value')
            ->setRequired(true);

        return $this;
    }
}
