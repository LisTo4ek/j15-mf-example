<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Tests\Helpers\ReflectionPropertyHelper;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusCreatedAndCurrencyUsdFixture extends Fixture
{
    public const string REF_ID = '62c17ae6aa6a64813232160a';
    public const string LOCALE = 'uk_GB';
    public const string IP = '127.0.0.1';
    public const string USER_AGENT = 'test_agent';
    public const string EMAIL = 'test@google.com';
    public const float AMOUNT = 1000.0;
    public const Currency CURRENCY = Currency::USD;

    public const string REFERENCE = '7f4c29e0-14aa-4f70-8339-fe6d298a59d9';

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

        $checkout->setPaymentOptions(
            [
                PaymentOption::CARD,
                PaymentOption::POINTS,
                PaymentOption::AFFIRM,
                PaymentOption::CARD_TERMINAL,
                PaymentOption::WIRE_TRANSFER,
                PaymentOption::VOUCHER,
                PaymentOption::DISCOUNT,
                PaymentOption::PROMO_CODE,
                PaymentOption::PAY_BY_BANK,
            ]
        );
        $checkout->getContact()->setEmail(self::EMAIL);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
