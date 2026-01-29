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
use App\Entity\Transaction;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusAuthorizedTypeClientVerificationFixture extends AbstractDependentFixture
{
    public const AMOUNT = 98000.0;
    public const PROVIDER = Provider::TOTAL_PROCESSING;
    public const PROVIDER_REF_ID = 'total_processing_client_verification_ref_id';
    public const PROVIDER_TRANSACTION_ID = 'total_processing_client_verification_transaction_id';

    public const REFERENCE = '622137a1-0f57-455e-ab42-e2f00eb28e3b';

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
            CheckoutChargeType::VERIFICATION,
            (new \DateTimeImmutable())->sub(new \DateInterval('P1Y'))
        );

        $transaction = new Transaction(
            $charge,
            TransactionType::AUTHORIZATION,
            self::AMOUNT,
            self::PROVIDER
        );
        $transaction->setProviderRefId(self::PROVIDER_REF_ID);
        $transaction->setStatus(TransactionStatus::SUCCESS);

        $charge->setOrderReference(self::PROVIDER_TRANSACTION_ID);
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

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
