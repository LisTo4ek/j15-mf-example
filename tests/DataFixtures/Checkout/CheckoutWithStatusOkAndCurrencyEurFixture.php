<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Tests\Helpers\ReflectionPropertyHelper;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusOkAndCurrencyEurFixture extends Fixture
{
    public const REF_ID = '62c5646493070808d010af7d';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.0.7';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 6000.0;
    public const CURRENCY = Currency::EUR;
    public const STATUS = CheckoutStatus::OK;

    public const REFERENCE = '016b3622-1de3-4884-8f9e-c8992037b4c6';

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

        $updatedAt = (new \DateTimeImmutable())->sub(new \DateInterval('P1Y1M'));

        ReflectionPropertyHelper::rflSetProperty($checkout, 'updatedAt', $updatedAt);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
