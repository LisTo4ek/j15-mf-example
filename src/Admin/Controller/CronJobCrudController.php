<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Configurator\CronJobFieldsConfigurator;
use App\Security\Entity\Role;
use Cron\CronBundle\Entity\CronJob;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

#[AdminCrud(routePath: '/cron-jobs', routeName: 'cronJobs')]
class CronJobCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return CronJob::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Cron jobs')
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['id' => 'ASC'])
            ->showEntityActionsInlined(false)
            ->setSearchFields(null)
            ->setEntityPermission(Role::ROLE_CRON_JOBS);
    }

    public function configureFields(string $pageName): iterable
    {
        return CronJobFieldsConfigurator::create()
            ->configureIdField()
            ->configureNameField()
            ->configureCommandField()
            ->configureScheduleField()
            ->configureDescriptionField()
            ->configureEnabledField()
            ->getFields();
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return parent::configureActions($actions)
            ->disable(EAConfig\Action::BATCH_DELETE);
    }
}
