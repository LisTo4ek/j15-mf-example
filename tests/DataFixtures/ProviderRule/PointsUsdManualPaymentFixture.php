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

final class PointsUsdManualPaymentFixture extends Fixture
{
    public const REFERENCE = '46d1dbb5-bc74-49f7-b488-eb11a6f714fc';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::POINTS,
            Currency::USD,
            Provider::MANUAL,
        );
        $rule->setCardBrand(null);
        $rule->setCheckoutFlowType(null);
        $rule->setIsRevenue(null);
        $rule->setMaxAmount(null);
        $rule->setActive(true);
        $rule->setChargeType(CheckoutChargeType::PAYMENT);
        $rule->setPriority(1);

        $manager->persist($rule);
        $manager->flush();

        $this->addReference(self::REFERENCE, $rule);
    }
}
