<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusPendingAndStipeAndNotFoundTransactionProviderFixture extends AbstractDependentFixture
{
    public const AMOUNT = 5250.0;
    public const PROVIDER = Provider::STRIPE;
    public const PROVIDER_REF_ID = null;
    public const PROVIDER_TRANSACTION_ID = '02eaa73c-aba0-42cf-a42b-96f4125af8c5/not_found';

    public const REFERENCE = '54d9a825-a8ef-4d0e-838c-94adbedfda8c';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionCardFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER
        );

        $transaction = new Transaction(
            $charge,
            TransactionType::AUTHORIZATION,
            $charge->getAmount(),
            self::PROVIDER
        );
        $transaction->setStatus(TransactionStatus::PENDING);
        $transaction->setProviderRefId(self::PROVIDER_REF_ID);

        $charge->setOrderReference(self::PROVIDER_TRANSACTION_ID);
        $charge->setStatus(CheckoutChargeStatus::PENDING);

        $manager->persist($charge);
        $manager->persist($transaction);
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
