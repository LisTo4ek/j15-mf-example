<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Configurator\ProviderAccountFieldsConfigurator;
use App\Entity\ProviderAccount;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class ProviderAccountCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ProviderAccount::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return $crud->setEntityLabelInSingular('Provider account')
            ->setEntityLabelInPlural('Provider accounts')
            ->setPageTitle(
                EAConfig\Crud::PAGE_DETAIL,
                static fn (
                    ProviderAccount $providerAccount,
                ): string => "Provider account: {$providerAccount->__toString()}",
            )
            ->setPageTitle(
                EAConfig\Crud::PAGE_NEW,
                'New provider account',
            )
            ->setPageTitle(
                EAConfig\Crud::PAGE_EDIT,
                static fn (
                    ProviderAccount $providerAccount,
                ): string => "Edit provider account: {$providerAccount->__toString()}"
            );
    }

    /**
     * @return iterable<FieldInterface>
     */
    public function configureFields(string $pageName): iterable
    {
        return ProviderAccountFieldsConfigurator::create()
            ->configureIdField()
            ->configureProviderField()
            ->configureAccountField()
            ->configureSettingsField()
            ->configureActiveField()
            ->getFields();
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return $actions
            ->disable(EAConfig\Action::BATCH_DELETE)
            ->add(EAConfig\Crud::PAGE_INDEX, EAConfig\Action::DETAIL);
    }
}
