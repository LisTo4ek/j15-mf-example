<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutPayment;
use App\Entity\CheckoutTripSegment;
use App\Entity\Customer;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\ClientVerificationStatus;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\PaymentAffirm;
use App\Entity\PaymentCard;
use App\Entity\PaymentPoints;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Customer\CustomerWithObjectIdExternalIdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusInitializedWithFullDataFixture extends AbstractDependentFixture
{
    public const REF_ID = '62e27570e22c2cd4e5b02d51';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.0.2';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 8000.0;
    public const CURRENCY = Currency::USD;
    public const STATUS = CheckoutStatus::INITIALIZED;

    public const ADDRESS_ZIP = '00002';
    public const ADDRESS_COUNTRY = 'test_country';
    public const ADDRESS_CITY = 'test_city';
    public const ADDRESS_LINE1 = 'test_line1';

    public const CONTACT_NAME = 'test_name';
    public const CONTACT_EMAIL = 'test_country';
    public const CONTACT_PHONE = 'test_city';

    public const REFERENCE = '779cce38-5ab6-4f90-947b-64e64c71a6a0';

    public function load(ObjectManager $manager): void
    {
        /** @var Customer $customer */
        $customer = $this->getReference(CustomerWithObjectIdExternalIdFixture::REFERENCE);

        $checkout = new Checkout(
            self::REF_ID,
            self::LOCALE,
            self::IP,
            self::USER_AGENT,
            self::AMOUNT,
            self::CURRENCY
        );

        $checkout->setCustomer($customer);

        $checkout->getAddress()->setZip(self::ADDRESS_ZIP);
        $checkout->getAddress()->setCountry(self::ADDRESS_COUNTRY);
        $checkout->getAddress()->setCity(self::ADDRESS_CITY);
        $checkout->getAddress()->setLine1(self::ADDRESS_LINE1);

        $checkout->getContact()->setName(self::CONTACT_NAME);
        $checkout->getContact()->setEmail(self::CONTACT_EMAIL);
        $checkout->getContact()->setPhone(self::CONTACT_PHONE);

        $checkout->getTrip()->addSegment(
            new CheckoutTripSegment(
                $checkout->getTrip(),
                new \DateTimeImmutable(),
                'LIS',
                'GRU'
            )
        );

        $checkout->getItems()->add(
            new CheckoutItem(
                $checkout,
                CheckoutItemType::FLIGHT,
                8000.0,
                'some_item'
            )
        );

        $cardPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::CARD,
            4000.0,
            null,
            new PaymentCard(
                'some_name',
                'some_number',
                'some_month',
                'some_year',
                'some_cvv',
                CardBrand::VISA,
                '1234',
                CryptoProvider::PLAIN,
            )
        );
        $cardPayment->setCardValidation(CardValidationStatus::SUCCESS);
        $cardPayment->setClientVerification(ClientVerificationStatus::FAILED);
        $cardCheckoutCharge = new CheckoutCharge(
            $cardPayment,
            4000.0,
            Provider::STRIPE
        );
        $cardPayment->addCharge($cardCheckoutCharge);

        $checkout->getPayments()->add($cardPayment);

        $pointsPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::POINTS,
            2000.0,
            null,
            null,
            new PaymentPoints(
                'some_type',
                2400
            )
        );
        $pointsCheckoutCharge = new CheckoutCharge(
            $pointsPayment,
            2000.0,
            Provider::MANUAL
        );
        $pointsPayment->addCharge($pointsCheckoutCharge);

        $checkout->getPayments()->add($pointsPayment);

        $affirmPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::AFFIRM,
            2000.0,
            null,
            null,
            null,
            new PaymentAffirm(
                'some_order_id',
                'some_checkout_id'
            )
        );
        $affirmCheckoutCharge = new CheckoutCharge(
            $affirmPayment,
            2000.0,
            Provider::AFFIRM
        );
        $affirmPayment->addCharge($affirmCheckoutCharge);

        $checkout->getPayments()->add($affirmPayment);

        $checkout->setStatus(self::STATUS);
        $checkout->setPaymentOptions([PaymentOption::CARD, PaymentOption::POINTS, PaymentOption::AFFIRM]);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }

    public function getDependencies(): array
    {
        return [
            CustomerWithObjectIdExternalIdFixture::class,
        ];
    }
}
