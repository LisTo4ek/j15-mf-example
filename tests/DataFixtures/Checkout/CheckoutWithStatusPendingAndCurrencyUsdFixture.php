<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusPendingAndCurrencyUsdFixture extends Fixture
{
    public const REF_ID = '62c5637cd33dd2c1790f0d16';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.0.3';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 3000.0;
    public const CURRENCY = Currency::USD;
    public const STATUS = CheckoutStatus::PENDING;
    public const RETURN_URL = 'https://www.business-class.com/';

    public const REFERENCE = '3ce5a421-f936-4195-baba-34eddcc3bfad';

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

        $checkout->setStatus(self::STATUS);
        $checkout->setReturnUrl(self::RETURN_URL);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
