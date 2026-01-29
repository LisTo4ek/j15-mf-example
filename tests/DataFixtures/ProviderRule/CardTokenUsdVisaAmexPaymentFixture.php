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

final class CardTokenUsdVisaAmexPaymentFixture extends Fixture
{
    public const REFERENCE = '43b147cd-e8c3-483a-8f16-af1d2f4e6ada';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::CARD_TOKEN,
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
