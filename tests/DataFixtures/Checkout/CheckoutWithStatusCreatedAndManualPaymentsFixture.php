<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Domain\Checkout\Builder\CheckoutItemFactory;
use App\Domain\Checkout\Builder\CheckoutPaymentFactory;
use App\Domain\Checkout\Builder\PaymentCardFactory;
use App\Domain\Checkout\Builder\PaymentPointsFactory;
use App\Entity\Checkout;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Tests\Helpers\ReflectionPropertyHelper;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusCreatedAndManualPaymentsFixture extends Fixture
{
    public const REF_ID = '53r362545178y9kky7039s8d';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.1.1';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 22000.0;
    public const CURRENCY = Currency::UAH;

    public const ADDRESS_ZIP = '00001';
    public const ADDRESS_COUNTRY = 'test_country';
    public const ADDRESS_CITY = 'test_city';
    public const ADDRESS_LINE1 = 'test_line1';

    public const CONTACT_NAME = 'test_name';
    public const CONTACT_EMAIL = 'test_country';
    public const CONTACT_PHONE = 'test_city';

    public const REFERENCE = 'f3250fe0-2292-4c10-8485-6be871760b9f';

    public function load(ObjectManager $manager): void
    {
        $checkout = new Checkout(
            self::REF_ID,
            self::LOCALE,
            self::IP,
            self::USER_AGENT,
            self::AMOUNT,
            self::CURRENCY
        );

        $checkout->getAddress()->setZip(self::ADDRESS_ZIP);
        $checkout->getAddress()->setCountry(self::ADDRESS_COUNTRY);
        $checkout->getAddress()->setCity(self::ADDRESS_CITY);
        $checkout->getAddress()->setLine1(self::ADDRESS_LINE1);

        $checkout->getContact()->setName(self::CONTACT_NAME);
        $checkout->getContact()->setEmail(self::CONTACT_EMAIL);
        $checkout->getContact()->setPhone(self::CONTACT_PHONE);

        $updatedAt = (new \DateTimeImmutable())->sub(new \DateInterval('P1Y'));

        ReflectionPropertyHelper::rflSetProperty($checkout, 'updatedAt', $updatedAt);

        $checkout->setPaymentOptions([PaymentOption::CARD, PaymentOption::POINTS]);

        CheckoutItemFactory::create(
            $checkout,
            CheckoutItemType::FLIGHT,
            20000,
            'test air ticket',
            false
        );

        CheckoutItemFactory::create(
            $checkout,
            CheckoutItemType::INSURANCE,
            2000,
            'test ticket protection',
            false
        );

        CheckoutPaymentFactory::create(
            $checkout,
            PaymentOption::CARD,
            20000,
            null,
            PaymentCardFactory::create(
                'test_cardholderName',
                'test_numberHash',
                'test_expMonthHash',
                'test_expYearHash',
                'test_cvvHash',
                CardBrand::DINERS_CLUB,
                '1234',
                CryptoProvider::AWS_KMS
            ),
            null,
            null,
            null,
            null,
        );

        CheckoutPaymentFactory::create(
            $checkout,
            PaymentOption::POINTS,
            2000,
            null,
            null,
            PaymentPointsFactory::create(
                'test_type',
                2400
            ),
            null,
            null,
            null,
        );

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
