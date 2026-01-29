<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Tests\Helpers\ReflectionPropertyHelper;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutWithStatusOkAndCurrencyUsdFixture extends Fixture
{
    use CheckoutAddressFixtureTrait;

    public const string REF_ID = '62c5646282960808d010af7d';
    public const string LOCALE = 'uk_GB';
    public const string IP = '127.0.0.6';
    public const string USER_AGENT = 'test_agent';
    public const float AMOUNT = 6000.0;
    public const Currency CURRENCY = Currency::USD;
    public const CheckoutFlowType FLOW_TYPE = CheckoutFlowType::ONLINE;
    public const CheckoutStatus STATUS = CheckoutStatus::OK;

    public const string REFERENCE = 'b6495653-f11a-4a03-a500-f5e0b82aa425';

    /**
     * @throws \DateInvalidOperationException
     */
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

        self::buildCheckoutAddress($checkout);

        $updatedAt = (new \DateTimeImmutable())->sub(new \DateInterval('P1Y1M'));

        ReflectionPropertyHelper::rflSetProperty($checkout, 'updatedAt', $updatedAt);

        $manager->persist($checkout);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkout);
    }
}
