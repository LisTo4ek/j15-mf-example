<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\ProviderRule;

use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CardValidationViaStripeFixture extends Fixture
{
    public const REFERENCE = '41cf306d-7c29-4dfc-b838-6621fe4cea09';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::CARD,
            null,
            Provider::STRIPE,
        );
        $rule->setCardBrand(null);
        $rule->setCheckoutFlowType(null);
        $rule->setIsRevenue(null);
        $rule->setMaxAmount(null);
        $rule->setActive(true);
        $rule->setChargeType(CheckoutChargeType::CARD_VALIDATION);
        $rule->setPriority(100);

        $manager->persist($rule);
        $manager->flush();

        $this->addReference(self::REFERENCE, $rule);
    }
}
