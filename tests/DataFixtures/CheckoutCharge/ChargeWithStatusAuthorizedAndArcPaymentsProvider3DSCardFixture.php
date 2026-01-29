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
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithArcPaymentsProviderAnd3DSCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture extends AbstractDependentFixture
{
    public const float AMOUNT = 2000.0;
    public const Provider PROVIDER = Provider::ARC_PAYMENTS;
    public const string PROVIDER_REF_ID = 'arc_payments_3DS_id';
    public const string PROVIDER_TRANSACTION_REF_ID = 'arc_payments_3DS_trans_id';

    public const string REFERENCE = '4457353e-ff2d-4608-88f0-a8d99eed185d';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithArcPaymentsProviderAnd3DSCardFixture::REFERENCE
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
        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId(self::PROVIDER_REF_ID);

        $charge->setOrderReference(self::PROVIDER_TRANSACTION_REF_ID);
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        $manager->persist($charge);
        $manager->persist($transaction);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithArcPaymentsProviderAnd3DSCardFixture::class,
        ];
    }
}
