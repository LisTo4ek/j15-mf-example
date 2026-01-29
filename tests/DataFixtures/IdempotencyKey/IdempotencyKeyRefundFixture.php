<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\IdempotencyKey;

use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\IdempotencyKey;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndAmexProviderFixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class IdempotencyKeyRefundFixture extends AbstractDependentFixture
{
    public const ID = '1f5ba0a0-46db-4574-8f40-d8f273b430ac';

    public const REFERENCE = '2e18ee63-d48f-40e4-9596-3e6330d1cebb';

    public function load(ObjectManager $manager): void
    {
        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndAmexProviderFixture::REFERENCE);

        $idempotencyKey = new IdempotencyKey(
            Uuid::fromString(self::ID),
            IdempotencyKeyEntityName::REFUND,
            $refund->getId()->toRfc4122()
        );

        $manager->persist($idempotencyKey);
        $manager->flush();

        $this->addReference(self::REFERENCE, $idempotencyKey);
    }

    public function getDependencies(): array
    {
        return [
            RefundWithStatusCreatedAndAmexProviderFixture::class,
        ];
    }
}
