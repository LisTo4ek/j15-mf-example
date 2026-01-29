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
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithAmexProviderAnd3DSCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 2000.0;
    public const PROVIDER = Provider::AMEX;
    public const PROVIDER_REF_ID = 'amex_without_3DS_id';
    public const PROVIDER_TRANSACTION_REF_ID = 'amex_3DS_trans_id';

    public const REFERENCE = '726f9286-3fd8-40b8-92eb-c8d271516e55';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithAmexProviderAnd3DSCardFixture::REFERENCE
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
            CheckoutPaymentWithAmexProviderAnd3DSCardFixture::class,
        ];
    }
}
