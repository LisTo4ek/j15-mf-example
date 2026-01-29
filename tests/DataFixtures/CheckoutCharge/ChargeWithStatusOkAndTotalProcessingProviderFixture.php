<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusOkAndTotalProcessingProviderFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::TOTAL_PROCESSING;
    public const PROVIDER_REF_ID = 'total_processing_ref_id';
    public const PROVIDER_TRANSACTION_ID = 'total_processing_transaction_id';

    public const REFERENCE = '9da703c1-a9f4-4cb3-9751-c0cdf1e051d5';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionCardFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER,
            CheckoutChargeType::PAYMENT,
            (new \DateTimeImmutable())->sub(new \DateInterval('P1Y')),
            (new \DateTimeImmutable())->sub(new \DateInterval('P360D'))
        );

        $charge->setProviderRefId(self::PROVIDER_REF_ID);
        $charge->setOrderReference(self::PROVIDER_TRANSACTION_ID);
        $charge->setStatus(CheckoutChargeStatus::OK);

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionCardFixture::class,
        ];
    }
}
