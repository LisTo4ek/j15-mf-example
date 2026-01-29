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

final class AffirmUsdAffirmPaymentFixture extends Fixture
{
    public const REFERENCE = '857e9459-3939-4e5f-bef2-cc88b4f0e240';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::AFFIRM,
            Currency::USD,
            Provider::AFFIRM,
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
