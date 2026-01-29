<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Tests\Helpers\ReflectionPropertyHelper;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture extends Fixture
{
    public const REF_ID = '62c5b2c07d5b3e688ec96e39';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.0.10';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 12000.0;
    public const CURRENCY = Currency::USD;

    public const REFERENCE = '7c94baf2-04a0-4134-b591-1e3795477800';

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

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
