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

final class ChargeWithStatusAuthorizedAndStipeProviderFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::STRIPE;
    public const PROVIDER_REF_ID = 'pi_3M2zH4F3hofkH2gl1NQFayrC';
    public const PROVIDER_TRANSACTION_ID = 'pi_3M2zH4F3hofkH2gl1NQFayrC';

    public const REFERENCE = '01aa2180-e247-474c-95ce-0edadf609461';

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
            (new \DateTimeImmutable())->sub(new \DateInterval('P20D'))
        );

        $transaction = new Transaction(
            $charge,
            TransactionType::AUTHORIZATION,
            $charge->getAmount(),
            self::PROVIDER
        );
        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId(self::PROVIDER_REF_ID);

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
