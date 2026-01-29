<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\IdempotencyKey;

use App\Entity\Checkout;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\IdempotencyKey;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class IdempotencyKeyCheckoutFixture extends AbstractDependentFixture
{
    public const ID = 'b66cbfbe-b695-4df0-8700-edb259731810';

    public const REFERENCE = 'a94dbd79-1397-474b-8137-bac4aeb8169f';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $idempotencyKey = new IdempotencyKey(
            Uuid::fromString(self::ID),
            IdempotencyKeyEntityName::CHECKOUT,
            $checkout->getId()->toRfc4122()
        );

        $manager->persist($idempotencyKey);
        $manager->flush();

        $this->addReference(self::REFERENCE, $idempotencyKey);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::class,
        ];
    }
}
