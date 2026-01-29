<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\ClientVerificationStatus;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;
use Symfony\Component\Uid\Uuid;

#[AdminCrud(routePath: '/charges', routeName: 'charges')]
class CheckoutChargeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return CheckoutCharge::class;
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setDateTimeFormat('yyyy-MM-dd HH:mm:ss')
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Charges')
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['id' => 'DESC'])
            ->showEntityActionsInlined();
    }

    public function configureFields(string $pageName): iterable
    {
        yield EAField\IdField::new('id')->hideOnForm();
        yield EAField\TextField::new('checkout.id', 'Checkout')->hideOnForm();
        yield EAField\ChoiceField::new('type')
            ->setChoices(CheckoutChargeType::cases())
            ->formatValue(static fn($value, CheckoutCharge $entity): string => $entity->getType()->value);
        yield EAField\MoneyField::new('amount')
            ->setCurrencyPropertyPath('checkout.currency.name')
            ->setStoredAsCents(false);
        yield EAField\MoneyField::new('capturedAmount')
            ->hideOnIndex()
            ->setCurrencyPropertyPath('checkout.currency.name')
            ->setStoredAsCents(false);
        yield EAField\ChoiceField::new('checkoutPayment.paymentOption')
            ->setLabel('Payment Option')
            ->setChoices(PaymentOption::cases())
            ->formatValue(static fn($value, CheckoutCharge $entity): string => $entity->getPaymentOption()->value);
        yield EAField\ChoiceField::new('checkoutPayment.status')
            ->hideOnIndex()
            ->setLabel('Payment status')
            ->setChoices(CheckoutStatus::cases())
            ->formatValue(
                static fn($value, CheckoutCharge $entity): string => $entity->getCheckoutPayment()->getStatus()->value
            );
        yield EAField\TextField::new('checkoutPayment.paymentCard.info')
            ->hideOnIndex()
            ->setLabel('Card');
        yield EAField\ChoiceField::new('provider')
            ->setChoices(Provider::cases())
            ->formatValue(static fn($value, CheckoutCharge $entity): ?string => $entity->getProvider()?->value);
        yield EAField\TextField::new('providerAccount.account')
            ->hideOnIndex()
            ->setLabel('Provider Account');
        yield EAField\TextField::new('providerRefId');
        yield EAField\TextField::new('orderReference');
        yield EAField\ChoiceField::new('status')
            ->setChoices(CheckoutChargeStatus::cases())
            ->formatValue(static fn($value, CheckoutCharge $entity): string => $entity->getStatus()->value);
        yield EAField\TextField::new('declineReason')
            ->hideOnIndex();
        yield EAField\DateTimeField::new('authorizedAt');
        yield EAField\DateTimeField::new('capturedAt');
        yield EAField\DateTimeField::new('updatedAt');
        yield EAField\ChoiceField::new('checkoutPayment.clientVerification')
            ->hideOnIndex()
            ->setLabel('Client verification')
            ->setChoices(ClientVerificationStatus::cases())
            ->formatValue(
                static fn($value, CheckoutCharge $entity): ?string => $entity->getCheckoutPayment(
                )->getClientVerification()?->value
            );
        yield EAField\ChoiceField::new('checkoutPayment.cardValidation')
            ->hideOnIndex()
            ->setLabel('Card validation')
            ->setChoices(CardValidationStatus::cases())
            ->formatValue(
                static fn($value, CheckoutCharge $entity): ?string => $entity->getCheckoutPayment()->getCardValidation(
                )?->value
            );
        yield EAField\TextField::new('3DSecureShortInfo')
            ->setLabel('3DS');
        yield EAField\BooleanField::new('isFinalStatus')
            ->hideOnIndex()
            ->renderAsSwitch(false)
            ->setDisabled();
        yield EAField\BooleanField::new('risky')
            ->hideOnIndex()
            ->renderAsSwitch(false)
            ->setDisabled();
        yield EAField\CollectionField::new('transactions');
    }

    public function configureActions(EAConfig\Actions $actions): EAConfig\Actions
    {
        return parent::configureActions($actions)
            ->disable(EAConfig\Action::DELETE)
            ->disable(EAConfig\Action::NEW)
            ->disable(EAConfig\Action::EDIT)
            ->add(EAConfig\Crud::PAGE_INDEX, EAConfig\Action::DETAIL);
    }

    public function createIndexQueryBuilder(
        SearchDto $searchDto,
        EntityDto $entityDto,
        FieldCollection $fields,
        FilterCollection $filters,
    ): QueryBuilder {
        $queryId = null;
        $queryCheckoutId = null;
        $queryStatus = null;
        if ($searchDto->getQuery()) {
            $queryId = \is_numeric($searchDto->getQuery()) ? $searchDto->getQuery() : null;
            if (!$queryId) {
                try {
                    $queryCheckoutId = Uuid::fromString($searchDto->getQuery());
                } catch (\Throwable) {
                    // Skip.
                }
                if (!$queryCheckoutId) {
                    $queryStatus = CheckoutChargeStatus::tryFrom($searchDto->getQuery());
                }
            }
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
        if ($queryId) {
            $qb->andWhere('entity.id = :id')
                ->setParameter('id', $queryId);
        } elseif ($queryCheckoutId) {
            $qb->innerJoin('entity.checkoutPayment', 'payment');
            $qb->andWhere('payment.checkout = :checkoutId')
                ->setParameter('checkoutId', $queryCheckoutId->toBinary());
        } elseif ($queryStatus) {
            $qb->andWhere('entity.status = :status')
                ->setParameter('status', $queryStatus->value);
        } else {
            $qb->andWhere('entity.status = :status')
                ->setParameter('status', CheckoutChargeStatus::PENDING->value);
            $qb->andWhere('entity.provider <> :excludedProvider')
                ->setParameter('excludedProvider', Provider::MANUAL);
        }

        return $qb;
    }
}
