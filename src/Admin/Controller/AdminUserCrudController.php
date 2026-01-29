<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Configurator\AdminUserFieldsConfigurator;
use App\Security\Entity\AdminUser;
use App\Security\Entity\Role;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;

#[AdminCrud(routePath: '/admin-users', routeName: 'adminUsers')]
final class AdminUserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return AdminUser::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Admin users')
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['id' => 'ASC'])
            ->showEntityActionsInlined()
            ->setEntityPermission(Role::ROLE_SUPER_ADMIN);
    }

    /** @return array<FieldInterface> */
    public function configureFields(string $pageName): iterable
    {
        return AdminUserFieldsConfigurator::create()
            ->configureIdField()
            ->configureEmailField()
            ->configurePasswordField($pageName === EAConfig\Crud::PAGE_NEW)
            ->configureRolesField()
            ->configureActiveField()
            ->getFields();
    }

    public function createIndexQueryBuilder(
        SearchDto $searchDto,
        EntityDto $entityDto,
        FieldCollection $fields,
        FilterCollection $filters,
    ): QueryBuilder {
        $query = $searchDto->getQuery();

        $searchDto = new SearchDto(
            $searchDto->getRequest(),
            $searchDto->getSearchableProperties(),
            null,
            $searchDto->getSort(),
            [],
            $searchDto->getAppliedFilters(),
        );

        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        if ($query) {
            $qb->andWhere('entity.id = :id OR entity.email = :id')
                ->setParameter('id', $query);
        }

        return $qb;
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return parent::configureActions($actions)
            ->disable(EAConfig\Action::BATCH_DELETE)
            ->disable(EAConfig\Action::DELETE);
    }
}
