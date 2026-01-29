<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusCanceledAndCurrencyUsdFixture extends Fixture
{
    public const REF_ID = '62c5642fd4e9f8153ee62db6';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.0.5';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 5000.0;
    public const CURRENCY = Currency::USD;
    public const STATUS = CheckoutStatus::CANCELED;

    public const REFERENCE = 'cdbba48d-7fef-4490-b43d-411e6c928d60';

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

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
