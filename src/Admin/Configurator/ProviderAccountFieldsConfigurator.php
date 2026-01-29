<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use App\Admin\EasyAdmin\Field\JsonTextareaField;
use App\Admin\EasyAdmin\Type\JsonCodeEditorType;
use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;

final class ProviderAccountFieldsConfigurator extends AbstractFieldsConfigurator
{
    public function configureIdField(): self
    {
        $this->fields[] = EAField\IdField::new('id')
            ->hideOnForm()
            ->setRequired(false)
            ->setColumns(6);

        return $this;
    }

    public function configureProviderField(): self
    {
        $this->fields[] = EAField\ChoiceField::new('provider')
            ->setChoices(Provider::cases())
            ->formatValue(static fn ($_, ProviderAccount $entity): string => $entity->getProvider()->value)
            ->setColumns(6);

        $this->fields[] = EAField\FormField::addRow();

        return $this;
    }

    public function configureAccountField(): self
    {
        $this->fields[] = EAField\TextField::new('account')
            ->setRequired(true)
            ->setEmptyData('')
            ->setColumns(6);

        $this->fields[] = EAField\FormField::addRow();

        return $this;
    }

    public function configureSettingsField(): self
    {
        $this->fields[] = EAField\CodeEditorField::new('settings')
            ->setFormType(JsonCodeEditorType::class)
            ->setLanguage('js')
            ->setColumns(6)
            ->onlyOnForms();

        $this->fields[] = EAField\FormField::addRow();

        $this->fields[] = JsonTextareaField::new('settings')
            ->onlyOnDetail();

        return $this;
    }

    public function configureActiveField(): self
    {
        $this->fields[] = EAField\BooleanField::new('active')
            ->setColumns(6);

        return $this;
    }
}
