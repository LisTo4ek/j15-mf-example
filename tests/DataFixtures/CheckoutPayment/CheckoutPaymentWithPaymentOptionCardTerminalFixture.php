<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutPayment;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentCard;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithPaymentOptionCardTerminalFixture extends AbstractDependentFixture
{
    public const AMOUNT = 20000.0;
    public const CARD_NUMBER = '371449635398431';

    public const REFERENCE = 'c904c7bb-b7b1-48e7-87b3-a9def8d9291a';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE
        );

        $paymentCard = new PaymentCard(
            'some_name some_sirname',
            self::CARD_NUMBER,
            'some_exp_month',
            'some_exp_year',
            'some_cvv',
            CardBrand::VISA,
            '1234',
            CryptoProvider::PLAIN,
        );

        $checkoutPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::CARD_TERMINAL,
            self::AMOUNT,
            null,
            $paymentCard,
            null,
            null
        );

        $manager->persist($checkoutPayment);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkoutPayment);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::class,
        ];
    }
}
