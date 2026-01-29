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
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithAmexProviderFailedCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 2000.0;
    public const CARD_NUMBER = '378282246310005';

    public const REFERENCE = 'bfe63a3b-24a0-4e88-b9b9-5fe109f1fed9';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusInitializedAndCurrencyUsdFixture::REFERENCE
        );

        $paymentCard = new PaymentCard(
            'Test Name',
            self::CARD_NUMBER,
            '1',
            '39',
            '1234',
            CardBrand::AMEX,
            '8431',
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
            CheckoutWithStatusInitializedAndCurrencyUsdFixture::class,
        ];
    }
}
