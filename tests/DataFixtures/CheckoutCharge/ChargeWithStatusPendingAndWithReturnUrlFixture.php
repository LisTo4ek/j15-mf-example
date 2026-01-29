<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentForPendingCheckoutFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusPendingAndWithReturnUrlFixture extends AbstractDependentFixture
{
    public const AMOUNT = 5350.0;
    public const PROVIDER = Provider::STRIPE;
    public const PROVIDER_REF_ID = 'pi_3LI77lF3hofkJ2gl7bwUYiRm';
    public const PROVIDER_TRANSACTION_ID = 'pi_3LI77lF3hofkJ2gl7bwUYiRm';
    public const RETURN_URL = 'https://www.business-class.xyz';

    public const REFERENCE = '821dd4af-21ae-4245-b35a-2c37065ac29d';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentForPendingCheckoutFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER
        );

        $charge->setProviderRefId(self::PROVIDER_REF_ID);
        $charge->setOrderReference(self::PROVIDER_TRANSACTION_ID);
        $charge->setStatus(CheckoutChargeStatus::PENDING);
        $charge->setReturnUrl(self::RETURN_URL);

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentForPendingCheckoutFixture::class,
        ];
    }
}
