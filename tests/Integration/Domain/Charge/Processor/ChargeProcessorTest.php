<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Charge\Processor;

use App\Domain\Charge\Processor\ChargeProcessor;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStipeProviderFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class ChargeProcessorTest extends FixtureAwareTestCase
{
    private ?ChargeProcessor $processor = null;

    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->processor = $container->get(ChargeProcessor::class);
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->processor = null;
    }

    #[Test]
    public function updateWillUpdateExistChargeEntity(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->executeFixtures();

        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        /** @var CheckoutCharge|null $charge */
        $charge = $chargeRepository->findOneBy(
            [
                'status' => CheckoutChargeStatus::CREATED,
                'provider' => ChargeWithStatusCreatedAndStipeProviderFixture::PROVIDER,
            ]
        );

        if (!$charge) {
            self::fail('Checkout charge has not exists');
        }

        $newStatus = CheckoutChargeStatus::PENDING;

        $charge->setStatus(CheckoutChargeStatus::PENDING);

        $this->processor->update($charge);

        /** @var CheckoutCharge $verifyCharge */
        $verifyCharge = $chargeRepository->findOneBy(
            ['provider' => ChargeWithStatusCreatedAndStipeProviderFixture::PROVIDER]
        );

        self::assertEquals($newStatus, $verifyCharge->getStatus());
    }
}
