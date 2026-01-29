<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\ProviderAccount;
use App\Entity\Transaction;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFixture;
use App\Tests\DataFixtures\ProviderAccount\ProviderAccountWithAffirmProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusOkAndAffirmProviderFixture extends AbstractDependentFixture
{
    public const float AMOUNT = 7000.0;
    public const Provider PROVIDER = Provider::AFFIRM;
    public const string PROVIDER_REF_ID = 'affirm_ref_id';
    public const string PROVIDER_TRANSACTION_ID = 'affirm_transaction_id';

    public const string REFERENCE = '074ee094-17d8-4ae4-bbec-59328ef5e844';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionAffirmFixture::REFERENCE
        );

        /** @var ProviderAccount $providerAccount */
        $providerAccount = $this->getReference(
            ProviderAccountWithAffirmProviderFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER,
            CheckoutChargeType::PAYMENT,
            (new \DateTimeImmutable())->sub(new \DateInterval('P1M')),
            (new \DateTimeImmutable())->sub(new \DateInterval('P25D'))
        );

        $transaction = new Transaction(
            $charge,
            TransactionType::AUTHORIZATION,
            $charge->getAmount(),
            self::PROVIDER
        );
        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId(self::PROVIDER_REF_ID);

        $charge->setProviderRefId(self::PROVIDER_REF_ID);
        $charge->setOrderReference(self::PROVIDER_TRANSACTION_ID);
        $charge->setStatus(CheckoutChargeStatus::OK);
        $charge->setProviderAccount($providerAccount);

        $manager->persist($charge);
        $manager->persist($transaction);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionAffirmFixture::class,
            ProviderAccountWithAffirmProviderFixture::class,
        ];
    }
}
