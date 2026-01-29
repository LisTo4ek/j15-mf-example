<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\ProviderRule;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CardUsdVisaAmexValidationFixture extends Fixture
{
    public const REFERENCE = '4ca25a00-aa60-43a7-a4dc-dc0d1a9ecef3';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::CARD,
            Currency::USD,
            Provider::AMEX,
        );
        $rule->setCardBrand(CardBrand::VISA);
        $rule->setCheckoutFlowType(null);
        $rule->setIsRevenue(null);
        $rule->setMaxAmount(null);
        $rule->setActive(true);
        $rule->setChargeType(CheckoutChargeType::CARD_VALIDATION);
        $rule->setPriority(1);

        $manager->persist($rule);
        $manager->flush();

        $this->addReference(self::REFERENCE, $rule);
    }
}
