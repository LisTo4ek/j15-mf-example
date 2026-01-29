<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutPayment;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentCard;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithStripeAmex3dsSecureCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const CARD_NUMBER = '378282246310005';

    public const REFERENCE = 'a52fe9e7-635a-41f8-bdc0-25c6779c1278';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusOkAndCurrencyUsdFixture::REFERENCE
        );

        $paymentCard = new PaymentCard(
            'Test Name',
            self::CARD_NUMBER,
            '05',
            '2027',
            '123',
            CardBrand::AMEX,
            '0005',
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
        $checkoutPayment->setStatus(CheckoutStatus::INITIALIZED);

        $manager->persist($checkoutPayment);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkoutPayment);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutWithStatusOkAndCurrencyUsdFixture::class,
        ];
    }
}
