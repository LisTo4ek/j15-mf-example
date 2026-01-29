<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use App\Admin\EasyAdmin\Field\EnumArrayField;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\TripStatus;
use EasyCorp\Bundle\EasyAdminBundle\Field as EAField;

final class CheckoutFieldsConfigurator extends AbstractFieldsConfigurator
{
    public function configureIdField(): self
    {
        $this->fields[] = EAField\TextField::new('id')->hideOnForm();

        return $this;
    }

    public function configureRefIdField(): self
    {
        $this->fields[] = EAField\TextField::new('refId');

        return $this;
    }

    public function configurePqIdField(): self
    {
        $this->fields[] = EAField\TextField::new('pqId');

        return $this;
    }

    public function configureCustomerIdField(): self
    {
        $this->fields[] = EAField\TextField::new('customerId')->hideOnIndex();

        return $this;
    }

    public function configureFlowTypeField(): self
    {
        $this->fields[] = EAField\ChoiceField::new('flowType')
            ->setChoices(CheckoutFlowType::cases())
            ->formatValue(static fn($value, Checkout $entity): ?string => $entity->getFlowType()?->value);

        return $this;
    }

    public function configureIsRevenueField(): self
    {
        $this->fields[] = EAField\BooleanField::new('isRevenue')
            ->renderAsSwitch(false)
            ->setDisabled();

        return $this;
    }

    public function configureAmountField(): self
    {
        $this->fields[] = EAField\MoneyField::new('amount')
            ->setCurrencyPropertyPath('currency.name')
            ->setStoredAsCents(false);

        return $this;
    }

    public function configureCurrencyField(): self
    {
        $this->fields[] = EAField\ChoiceField::new('currency')
            ->setChoices(Currency::cases())
            ->formatValue(static fn($value, Checkout $entity): string => $entity->getCurrency()->value);

        return $this;
    }

    public function configureStatusField(): self
    {
        $this->fields[] = EAField\ChoiceField::new('status')
            ->setChoices(CheckoutStatus::cases())
            ->formatValue(static fn($value, Checkout $entity): string => $entity->getStatus()->value);

        return $this;
    }

    public function configureTripStatusField(): self
    {
        $this->fields[] = EAField\ChoiceField::new('tripStatus')
            ->setChoices(TripStatus::cases())
            ->formatValue(static fn($value, Checkout $entity): ?string => $entity->getTripStatus()?->value);

        return $this;
    }

    public function configureLocaleField(): self
    {
        $this->fields[] = EAField\TextField::new('locale')->hideOnIndex();

        return $this;
    }

    public function configureIpField(): self
    {
        $this->fields[] = EAField\TextField::new('ip')->hideOnIndex();

        return $this;
    }

    public function configureUserAgentField(): self
    {
        $this->fields[] = EAField\TextField::new('userAgent')->hideOnIndex();

        return $this;
    }

    public function configureCreatedAtField(): self
    {
        $this->fields[] = EAField\DateTimeField::new('createdAt');

        return $this;
    }

    public function configureUpdatedAtField(): self
    {
        $this->fields[] = EAField\DateTimeField::new('updatedAt');

        return $this;
    }

    public function configureTripStatusUpdatedAtField(): self
    {
        $this->fields[] = EAField\DateTimeField::new('tripStatusUpdatedAt')->hideOnIndex();

        return $this;
    }

    public function configurePaymentOptionsField(): self
    {
        $this->fields[] = EnumArrayField::new('paymentOptions')->hideOnIndex();

        return $this;
    }

    public function configureItemsField(): self
    {
        $this->fields[] = EAField\CollectionField::new('items');

        return $this;
    }

    public function configurePaymentsField(): self
    {
        $this->fields[] = EAField\CollectionField::new('payments');

        return $this;
    }

    public function configureContactFields(): self
    {
        $this->fields[] = EAField\TextField::new('contact.name')->hideOnIndex();
        $this->fields[] = EAField\TextField::new('contact.phone')->hideOnIndex();
        $this->fields[] = EAField\TextField::new('contact.email')->hideOnIndex();
        $this->fields[] = EAField\TextField::new('address.fullAddress')->hideOnIndex();

        return $this;
    }
}
