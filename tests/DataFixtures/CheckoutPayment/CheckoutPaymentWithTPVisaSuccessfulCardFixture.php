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
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyEurFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithTPVisaSuccessfulCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const CARD_NUMBER = '4200000000000091';

    public const REFERENCE = 'af8eabbb-79f2-463f-b192-6b7592df9d9b';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusOkAndCurrencyEurFixture::REFERENCE
        );

        $paymentCard = new PaymentCard(
            'Test Name',
            self::CARD_NUMBER,
            '05',
            '2027',
            '123',
            CardBrand::VISA,
            '0091',
            CryptoProvider::PLAIN,
        );

        $checkoutPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::CARD,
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
            CheckoutWithStatusOkAndCurrencyEurFixture::class,
        ];
    }
}
