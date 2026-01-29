<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\ProviderRule;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CardUsdMasterArcOnlinePaymentFixture extends Fixture
{
    public const REFERENCE = '2031bf97-ae5d-4994-b9de-bb7880545c7f';

    public function load(ObjectManager $manager): void
    {
        $rule = new ProviderRule(
            PaymentOption::CARD,
            Currency::USD,
            Provider::ARC_PAYMENTS,
        );
        $rule->setCardBrand(CardBrand::MASTERCARD);
        $rule->setCheckoutFlowType(CheckoutFlowType::ONLINE);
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
