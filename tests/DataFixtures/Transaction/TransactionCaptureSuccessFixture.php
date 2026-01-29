<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Transaction;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndStipeProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class TransactionCaptureSuccessFixture extends AbstractDependentFixture
{
    public const string REFERENCE = 'ab6d63f1-de94-4481-ad20-aaf8e9e6eae4';
    public const string REF_ID = 'e51b37f1-1619-4859-a71f-1f58538039ea';
    public const float AMOUNT = ChargeWithStatusOkAndStipeProviderFixture::AMOUNT;

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusOkAndStipeProviderFixture::REFERENCE
        );

        $transaction = new Transaction(
            $charge,
            TransactionType::CAPTURE,
            self::AMOUNT,
            $charge->getProvider(),
        );

        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId(self::REF_ID);

        $manager->persist($transaction);
        $manager->flush();

        $this->addReference(self::REFERENCE, $transaction);
    }

    public function getDependencies(): array
    {
        return [
            ChargeWithStatusOkAndStipeProviderFixture::class,
        ];
    }
}
