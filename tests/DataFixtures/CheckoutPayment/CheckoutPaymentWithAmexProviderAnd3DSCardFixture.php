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

final class CheckoutPaymentWithAmexProviderAnd3DSCardFixture extends AbstractDependentFixture
{
    public const float AMOUNT = 2000.0;
    public const string CARD_NUMBER = '340000099900051';

    public const string REFERENCE = 'e11db0c5-4b2e-4b73-a5a2-23a472a1da9a';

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
            '0051',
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
