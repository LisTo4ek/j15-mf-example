<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusInitializedCreatedOneYearAgoFixture extends Fixture
{
    public const REF_ID = '62e2ee60761c2837d0e9ffb9';
    public const LOCALE = 'uk_GB';
    public const IP = '127.0.0.2';
    public const USER_AGENT = 'test_agent';
    public const AMOUNT = 4000.0;
    public const CURRENCY = Currency::EUR;
    public const FLOW_TYPE = CheckoutFlowType::ONLINE;
    public const STATUS = CheckoutStatus::INITIALIZED;

    public const REFERENCE = '3c6bc610-44b2-48f8-87d6-bc244fa31415';

    public function load(ObjectManager $manager): void
    {
        $checkout = new Checkout(
            self::REF_ID,
            self::LOCALE,
            self::IP,
            self::USER_AGENT,
            self::AMOUNT,
            self::CURRENCY,
            self::FLOW_TYPE,
            null,
            (new \DateTimeImmutable())->sub(new \DateInterval('P1Y'))
        );

        $checkout->setStatus(self::STATUS);
        $checkout->setPaymentOptions([PaymentOption::CARD, PaymentOption::POINTS, PaymentOption::AFFIRM]);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
