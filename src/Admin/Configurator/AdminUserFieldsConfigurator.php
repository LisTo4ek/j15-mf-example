<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;

final class AdminUserFieldsConfigurator extends AbstractFieldsConfigurator
{
    public function configureIdField(): self
    {
        $this->fields[] = EAField\IdField::new('id')->hideOnForm();

        return $this;
    }

    public function configureEmailField(): self
    {
        $this->fields[] = EAField\EmailField::new('email');

        return $this;
    }

    public function configurePasswordField(bool $required): self
    {
        $this->fields[] = EAField\TextField::new('password')
            ->setFormType(RepeatedType::class)
            ->setFormTypeOptions([
                'type' => PasswordType::class,
                'first_options' => ['label' => 'Password', 'hash_property_path' => 'password'],
                'second_options' => ['label' => 'Password (repeat)'],
                'mapped' => false,
                'required' => $required,
            ])
            ->onlyOnForms();

        return $this;
    }

    public function configureActiveField(): self
    {
        $this->fields[] = EAField\BooleanField::new('active');

        return $this;
    }

    public function configureRolesField(): self
    {
        $this->fields[] = EAField\ArrayField::new('roles');

        return $this;
    }
}
