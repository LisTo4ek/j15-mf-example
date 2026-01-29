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

final class CheckoutPaymentWithPayntVisaSuccessfulCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const CARD_NUMBER = '4532735697402881';

    public const REFERENCE = '2e5ba767-2a86-4096-8ba9-f3b9dc920eb3';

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
            '2881',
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
