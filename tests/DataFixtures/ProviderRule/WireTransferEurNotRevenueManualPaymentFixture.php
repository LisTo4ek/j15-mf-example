<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\ProviderRule;

use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class WireTransferEurNotRevenueManualPaymentFixture extends Fixture
{
    public const REFERENCE = '2e0f6ef9-979d-418c-a8cb-a311252727b0';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::WIRE_TRANSFER,
            Currency::EUR,
            Provider::MANUAL,
        );
        $rule->setCardBrand(null);
        $rule->setCheckoutFlowType(null);
        $rule->setIsRevenue(false);
        $rule->setMaxAmount(null);
        $rule->setActive(true);
        $rule->setChargeType(CheckoutChargeType::PAYMENT);
        $rule->setPriority(1);

        $manager->persist($rule);
        $manager->flush();

        $this->addReference(self::REFERENCE, $rule);
    }
}
