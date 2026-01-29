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
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithStripeIncorrectCvvCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const CARD_NUMBER = '4242424242424242';

    public const REFERENCE = 'a85ef9c2-0bdc-479c-874b-efcfedaeb433';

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
            CardBrand::VISA,
            '4242',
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
            CheckoutWithStatusOkAndCurrencyUsdFixture::class,
        ];
    }
}
