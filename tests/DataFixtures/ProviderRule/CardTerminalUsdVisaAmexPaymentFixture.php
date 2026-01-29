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

final class CardTerminalUsdVisaAmexPaymentFixture extends Fixture
{
    public const REFERENCE = '31ebac90-a453-45e5-98ec-3c697ac2ba62';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::CARD_TERMINAL,
            Currency::USD,
            Provider::AMEX,
        );
        $rule->setCardBrand(CardBrand::VISA);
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
