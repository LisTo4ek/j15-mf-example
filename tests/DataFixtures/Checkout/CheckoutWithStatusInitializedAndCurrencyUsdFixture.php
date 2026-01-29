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

final class CheckoutWithStatusInitializedAndCurrencyUsdFixture extends Fixture
{
    public const string REF_ID = '62c5632cea8d9fc33b00fa6e';
    public const string LOCALE = 'uk_GB';
    public const string IP = '127.0.0.2';
    public const string USER_AGENT = 'test_agent';
    public const float AMOUNT = 2000.0;
    public const Currency CURRENCY = Currency::USD;
    public const CheckoutFlowType FLOW_TYPE = CheckoutFlowType::B2B;
    public const CheckoutStatus STATUS = CheckoutStatus::INITIALIZED;

    public const string REFERENCE = 'f4487519-189b-4ca3-bbf8-44e1b5feaf26';

    public function load(ObjectManager $manager): void
    {
        $checkout = new Checkout(
            self::REF_ID,
            self::LOCALE,
            self::IP,
            self::USER_AGENT,
            self::AMOUNT,
            self::CURRENCY,
            self::FLOW_TYPE
        );

        $checkout->setStatus(self::STATUS);
        $checkout->setPaymentOptions([PaymentOption::CARD, PaymentOption::POINTS, PaymentOption::AFFIRM]);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
