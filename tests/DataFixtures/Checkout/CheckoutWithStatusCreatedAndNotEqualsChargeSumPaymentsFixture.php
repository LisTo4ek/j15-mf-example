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

final class CheckoutWithStatusCreatedAndNotEqualsChargeSumPaymentsFixture extends Fixture
{
    public const REF_ID = '62c5ccd230cfb6cee0028356';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.1.1';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 12000.0;
    public const CURRENCY = Currency::USD;

    public const REFERENCE = 'e701ee69-7bd6-4b2c-8f45-dcbb9bc07ca7';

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

        $updatedAt = (new \DateTimeImmutable())->sub(new \DateInterval('P1Y'));

        ReflectionPropertyHelper::rflSetProperty($checkout, 'updatedAt', $updatedAt);

        $checkout->setPaymentOptions([PaymentOption::CARD, PaymentOption::POINTS]);

        CheckoutItemFactory::create(
            $checkout,
            CheckoutItemType::FLIGHT,
            10000,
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
            10000,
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
