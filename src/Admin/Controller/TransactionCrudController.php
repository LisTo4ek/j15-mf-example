<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Transaction\Processor\TransactionProcessor;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\BatchActionDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;
use Symfony\Component\HttpFoundation\Response;

#[AdminCrud(routePath: '/transactions', routeName: 'transactions')]
class TransactionCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly TransactionProcessor $transactionProcessor,
        private readonly ChargeUpdateService $chargeUpdateService,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Transaction::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setDateTimeFormat('yyyy-MM-dd HH:mm:ss')
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Transactions')
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['id' => 'DESC'])
            ->showEntityActionsInlined();
    }

    public function configureFields(string $pageName): iterable
    {
        yield EAField\IdField::new('id')->setDisabled();
        yield EAField\AssociationField::new('charge')
            ->hideOnForm()
            ->setDisabled();
        yield EAField\ChoiceField::new('type')
            ->setDisabled()
            ->setChoices(TransactionType::cases())
            ->formatValue(static fn ($value, Transaction $entity): string => $entity->getType()->name);
        yield EAField\MoneyField::new('amount')
            ->setDisabled()
            ->setCurrencyPropertyPath('charge.checkout.currency.name')
            ->setStoredAsCents(false);
        yield EAField\ChoiceField::new('status')
            ->setChoices(TransactionStatus::cases())
            ->formatValue(static fn ($value, Transaction $entity): string => $entity->getStatus()->name);
        yield EAField\ChoiceField::new('provider')
            ->setDisabled()
            ->setChoices(Provider::cases())
            ->formatValue(static fn ($value, Transaction $entity): string => $entity->getProvider()->value);
        yield EAField\TextField::new('providerRefId');
        yield EAField\TextField::new('declineReason')
            ->hideOnIndex()
            ->setDisabled();
        yield EAField\DateTimeField::new('createdAt')
            ->setDisabled();
        yield EAField\DateTimeField::new('processedAt')
            ->setDisabled();
        yield EAField\BooleanField::new('cancelled')
            ->hideOnIndex();
        yield EAField\BooleanField::new('auto')
            ->hideOnIndex();
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return parent::configureActions($actions)
            ->disable(EAConfig\Action::DELETE)
            ->disable(EAConfig\Action::NEW)
            ->addBatchAction(
                EAConfig\Action::new('Flush pending', 'Flush pending')
                    ->linkToCrudAction('flushPending')
                    ->addCssClass('btn btn-primary')
                    ->setIcon('fa fa-user-check')
            );
    }

    public function createIndexQueryBuilder(
        SearchDto $searchDto,
        EntityDto $entityDto,
        FieldCollection $fields,
        FilterCollection $filters,
    ): QueryBuilder {
        $queryId = \is_numeric($searchDto->getQuery()) ? (int) $searchDto->getQuery() : null;
        $queryStatus = !$queryId ? TransactionStatus::tryFrom($searchDto->getQuery()) : null;

        $searchDto = new SearchDto(
            $searchDto->getRequest(),
            $searchDto->getSearchableProperties(),
            null,
            $searchDto->getSort(),
            [],
            $searchDto->getAppliedFilters(),
        );

        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        if ($queryId) {
            $qb->andWhere('entity.id = :id OR entity.charge = :id')
                ->setParameter('id', $queryId);
        } elseif ($queryStatus) {
            $qb->andWhere('entity.status = :status')
                ->setParameter('status', $queryStatus->value);
        } else {
            $qb->andWhere('entity.status IN (:statuses)')
                ->setParameter('statuses', [
                    TransactionStatus::PENDING->value,
                    TransactionStatus::INCOMPLETE->value,
                ]);
        }

        return $qb;
    }

    public function flushPending(BatchActionDto $batchActionDto): Response
    {
        foreach ($batchActionDto->getEntityIds() as $id) {
            /** @var Transaction|null $transaction */
            $transaction = $this->em->find(Transaction::class, $id);
            if ($transaction) {
                $this->transactionProcessor->failPendingOrIncomplete($transaction);
                $this->chargeUpdateService->updateCharge($transaction->getCharge());
            }
        }

        return $this->redirect($batchActionDto->getReferrerUrl());
    }
}
