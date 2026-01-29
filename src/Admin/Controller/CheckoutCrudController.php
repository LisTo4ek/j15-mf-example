<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Configurator\CheckoutFieldsConfigurator;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use Symfony\Component\Uid\Uuid;

#[AdminCrud(routePath: '/checkouts', routeName: 'checkouts')]
class CheckoutCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Checkout::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setDateTimeFormat('yyyy-MM-dd HH:mm:ss')
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Checkouts')
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return CheckoutFieldsConfigurator::create()
            ->configureIdField()
            ->configureRefIdField()
            ->configurePqIdField()
            ->configureCustomerIdField()
            ->configureFlowTypeField()
            ->configureIsRevenueField()
            ->configureAmountField()
            ->configureCurrencyField()
            ->configureStatusField()
            ->configureTripStatusField()
            ->configureLocaleField()
            ->configureIpField()
            ->configureUserAgentField()
            ->configureCreatedAtField()
            ->configureUpdatedAtField()
            ->configureTripStatusUpdatedAtField()
            ->configurePaymentOptionsField()
            ->configureItemsField()
            ->configurePaymentsField()
            ->configureContactFields()
            ->getFields();
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return parent::configureActions($actions)
            ->disable(EAConfig\Action::DELETE)
            ->disable(EAConfig\Action::EDIT)
            ->disable(EAConfig\Action::NEW)
            ->add(EAConfig\Crud::PAGE_INDEX, EAConfig\Action::DETAIL);
    }

    public function createIndexQueryBuilder(
        SearchDto $searchDto,
        EntityDto $entityDto,
        FieldCollection $fields,
        FilterCollection $filters
    ): QueryBuilder {
        if ($searchDto->getQuery()) {
            try {
                $queryCheckoutId = Uuid::fromString($searchDto->getQuery());
            } catch (\Throwable) {
                $queryCheckoutId = null;
            }
        } else {
            $queryCheckoutId = null;
        }

        $searchDto = new SearchDto(
            $searchDto->getRequest(),
            $searchDto->getSearchableProperties(),
            null,
            $searchDto->getSort(),
            [],
            $searchDto->getAppliedFilters(),
        );

        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        if ($queryCheckoutId) {
            $qb->andWhere('entity.id = :checkoutId')
                ->setParameter('checkoutId', $queryCheckoutId->toBinary());
        } else {
            $date120DaysBefore = new \DateTimeImmutable('-120 days');
            $qb->andWhere('entity.status IN (:statuses)')
                ->setParameter('statuses', [
                    CheckoutStatus::OK,
                    CheckoutStatus::FAILED,
                    CheckoutStatus::PENDING,
                ]);
            $qb->andWhere('entity.createdAt >= :createdAt')
                ->setParameter('createdAt', $date120DaysBefore);
        }

        return $qb;
    }
}
