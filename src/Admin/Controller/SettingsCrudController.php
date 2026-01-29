<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Configurator\SettingsFieldsConfigurator;
use App\Entity\Settings;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

#[AdminCrud(routePath: '/settings', routeName: 'settings')]
class SettingsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Settings::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Settings')
            ->setPaginatorPageSize(20);
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return parent::configureActions($actions)
            ->disable(EAConfig\Action::DELETE)
            ->disable(EAConfig\Action::NEW)
            ->add(EAConfig\Crud::PAGE_INDEX, EAConfig\Action::DETAIL);
    }

    /**
     * @return iterable<FieldInterface>
     */
    public function configureFields(string $pageName): iterable
    {
        return SettingsFieldsConfigurator::create()
            ->configureNameField()
            ->configureTypeField()
            ->configureValueField()
            ->getFields();
    }
}
