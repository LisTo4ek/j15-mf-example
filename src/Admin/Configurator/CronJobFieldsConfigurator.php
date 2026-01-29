<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;

final class CronJobFieldsConfigurator extends AbstractFieldsConfigurator
{
    public function configureIdField(): self
    {
        $this->fields[] = EAField\IntegerField::new('id')
            ->onlyOnIndex();

        return $this;
    }

    public function configureNameField(): self
    {
        $this->fields[] = EAField\TextField::new('name');

        return $this;
    }

    public function configureCommandField(): self
    {
        $this->fields[] = EAField\TextField::new('command');

        return $this;
    }

    public function configureScheduleField(): self
    {
        $this->fields[] = EAField\TextField::new('schedule');

        return $this;
    }

    public function configureEnabledField(): self
    {
        $this->fields[] = EAField\BooleanField::new('enabled');

        return $this;
    }

    public function configureDescriptionField(): self
    {
        $this->fields[] = EAField\TextField::new('description')
            ->hideOnIndex();

        return $this;
    }
}
