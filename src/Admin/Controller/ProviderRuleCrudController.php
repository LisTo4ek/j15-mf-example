<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Config as EAConfig;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;
use EasyCorp\Bundle\EasyAdminBundle\Filter as EAFilter;
use Symfony\Component\Form\Extension\Core\Type\EnumType;

#[AdminCrud(routePath: '/provider-rules', routeName: 'providerRules')]
class ProviderRuleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ProviderRule::class;
    }

    public function createEntity(string $entityFqcn): ProviderRule
    {
        return new ProviderRule(
            PaymentOption::CARD,
            null,
            Provider::DEFAULT,
        );
    }

    public function configureCrud(EAConfig\Crud $crud): EAConfig\Crud
    {
        return parent::configureCrud($crud)
            ->setPageTitle(EAConfig\Crud::PAGE_INDEX, 'Provider rules')
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['id' => 'ASC']);
    }

    public function configureFilters(EAConfig\Filters $filters): EAConfig\Filters
    {
        return parent::configureFilters($filters)
            ->add(EAFilter\ChoiceFilter::new('paymentOption')->setChoices(PaymentOption::getTitles()))
            ->add(EAFilter\ChoiceFilter::new('chargeType')->setChoices(CheckoutChargeType::getTitles()))
            ->add(EAFilter\ChoiceFilter::new('paymentCurrency')->setChoices(Currency::getTitles()));
    }

    public function configureFields(string $pageName): iterable
    {
        if ($pageName === EAConfig\Crud::PAGE_NEW) {
            return $this->configureNewPageFields();
        }

        if ($pageName === EAConfig\Crud::PAGE_DETAIL || $pageName === EAConfig\Crud::PAGE_EDIT) {
            return $this->configureEditPageFields();
        }

        return $this->configureIndexPageFields();
    }

    /**
     * @return array<FieldInterface>
     */
    private function configureIndexPageFields(): array
    {
        [
            $id,
            $paymentOption,
            $paymentCurrency,
            $cardBrand,
            $checkoutFlowType,
            $isRevenue,
            $minAmount,
            $maxAmount,
            $provider,
            $chargeType,
            $priority,
            $active,
        ] = $this->getFields();

        return [
            $id,
            $paymentOption,
            $paymentCurrency,
            $cardBrand,
            $checkoutFlowType,
            $isRevenue instanceof EAField\ChoiceField ? $isRevenue->setDisabled() : $isRevenue,
            $minAmount,
            $maxAmount,
            $provider,
            $chargeType,
            $priority,
            $active,
        ];
    }

    /**
     * @return array<FieldInterface>
     */
    private function configureEditPageFields(): array
    {
        [
            $id,
            $paymentOption,
            $paymentCurrency,
            $cardBrand,
            $checkoutFlowType,
            $isRevenue,
            $minAmount,
            $maxAmount,
            $provider,
            $chargeType,
            $priority,
            $active,
        ] = $this->getFields();

        return [
            $id instanceof EAField\IdField ? $id->setColumns(3)->setDisabled() : $id,
            EAField\FormField::addRow(),
            $paymentOption,
            EAField\FormField::addRow(),
            $paymentCurrency,
            EAField\FormField::addRow(),
            $cardBrand,
            EAField\FormField::addRow(),
            $checkoutFlowType,
            EAField\FormField::addRow(),
            $isRevenue,
            EAField\FormField::addRow(),
            $minAmount,
            $maxAmount,
            $provider,
            EAField\FormField::addRow(),
            $chargeType,
            EAField\FormField::addRow(),
            $priority,
            $active,
        ];
    }

    /**
     * @return array<FieldInterface>
     */
    private function configureNewPageFields(): array
    {
        [
            $id,
            $paymentOption,
            $paymentCurrency,
            $cardBrand,
            $checkoutFlowType,
            $isRevenue,
            $minAmount,
            $maxAmount,
            $provider,
            $chargeType,
            $priority,
            $active,
        ] = $this->getFields();

        return [
            $paymentOption,
            EAField\FormField::addRow(),
            $paymentCurrency,
            EAField\FormField::addRow(),
            $cardBrand,
            EAField\FormField::addRow(),
            $checkoutFlowType,
            EAField\FormField::addRow(),
            $isRevenue,
            EAField\FormField::addRow(),
            $minAmount,
            $maxAmount,
            $provider,
            EAField\FormField::addRow(),
            $chargeType,
            EAField\FormField::addRow(),
            $priority,
            $active,
        ];
    }

    /**
     * @return array<FieldInterface>
     */
    private function getFields(): array
    {
        return [
            EAField\IdField::new('id')->setDisabled(),
            EAField\ChoiceField::new('paymentOption', 'Payment option')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return $entity->getPaymentOption()->value;
                })
                ->setFormType(EnumType::class)
                ->setFormTypeOptions([
                    'class' => PaymentOption::class,
                    'choices' => PaymentOption::availableForRules(),
                ])
                ->setRequired(true)
                ->setColumns(3),
            EAField\ChoiceField::new('paymentCurrency', 'Currency')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return $entity->getPaymentCurrency()?->value;
                })
                ->setFormType(EnumType::class)
                ->setFormTypeOptions([
                    'class' => Currency::class,
                    'choices' => Currency::cases(),
                ])
                ->setEmptyData()
                ->setRequired(false)
                ->setColumns(3),
            EAField\ChoiceField::new('cardBrand', 'Brand')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return $entity->getCardBrand()?->value;
                })
                ->setFormType(EnumType::class)
                ->setFormTypeOptions([
                    'class' => CardBrand::class,
                    'choices' => CardBrand::cases(),
                ])
                ->setEmptyData()
                ->setRequired(false)
                ->setColumns(3),
            EAField\ChoiceField::new('checkoutFlowType', 'Flow')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return $entity->getCheckoutFlowType()?->value;
                })
                ->setFormType(EnumType::class)
                ->setFormTypeOptions([
                    'class' => CheckoutFlowType::class,
                    'choices' => CheckoutFlowType::cases(),
                ])
                ->setEmptyData()
                ->setRequired(false)
                ->setColumns(3),
            EAField\ChoiceField::new('isRevenue', 'Revenue')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return match ($entity->getIsRevenue()) {
                        false => 'No',
                        true => 'Yes',
                        default => null,
                    };
                })
                ->setChoices([
                    'No' => 0,
                    'Yes' => 1,
                ])
                ->setEmptyData()
                ->setRequired(false)
                ->setColumns(3),
            EAField\NumberField::new('minAmount')
                ->setEmptyData()
                ->setRequired(false),
            EAField\NumberField::new('maxAmount')
                ->setEmptyData()
                ->setRequired(false),
            EAField\ChoiceField::new('provider')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return $entity->getProvider()->value;
                })
                ->setFormType(EnumType::class)
                ->setFormTypeOptions([
                    'class' => Provider::class,
                    'choices' => Provider::availableForRules(),
                ])
                ->setRequired(true)
                ->setColumns(3),
            EAField\ChoiceField::new('chargeType')
                ->formatValue(static function ($value, ProviderRule $entity) {
                    return $entity->getChargeType()->value;
                })
                ->setFormType(EnumType::class)
                ->setFormTypeOptions([
                    'class' => CheckoutChargeType::class,
                    'choices' => CheckoutChargeType::cases(),
                ])
                ->setRequired(true)
                ->setColumns(3),
            EAField\IntegerField::new('priority')
                ->setRequired(true),
            EAField\BooleanField::new('active')
                ->setRequired(false),
        ];
    }
}
