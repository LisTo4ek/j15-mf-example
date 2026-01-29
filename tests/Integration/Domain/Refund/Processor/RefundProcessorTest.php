<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Refund\Processor;

use App\Domain\Refund\Processor\RefundProcessor;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndManualProviderFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class RefundProcessorTest extends FixtureAwareTestCase
{
    private ?RefundProcessor $processor = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->processor = $container->get(RefundProcessor::class);
    }

    protected function tearDown(): void
    {
        $this->processor = null;

        parent::tearDown();
    }

    #[Test]
    public function createWillCreateNewRefund(): void
    {
        $amount = 1976.25;
        $provider = Provider::TOTAL_PROCESSING;

        $this->addFixture(ChargeWithStatusAuthorizedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE);
        $checkout = $charge->getCheckout();

        $refundRepository = $this->em->getRepository(Refund::class);

        $refund = $refundRepository->findOneBy(['checkout' => $checkout]);

        if (!empty($refund)) {
            self::fail('Refund already exists');
        }

        $refund = new Refund(
            $checkout,
            $charge,
            $amount,
            $provider
        );

        $this->processor->create($refund);

        /** @var Refund $verifyRefund */
        $verifyRefund = $refundRepository->findOneBy(['checkout' => $checkout]);

        self::assertInstanceOf(Refund::class, $verifyRefund);
        self::assertEquals($checkout, $verifyRefund->getCheckout());
        self::assertEquals($charge, $verifyRefund->getCheckoutCharge());
        self::assertEqualsWithDelta($amount, $verifyRefund->getAmount(), .001);
        self::assertEquals($provider, $verifyRefund->getProvider());
        self::assertEquals(RefundStatus::CREATED, $verifyRefund->getStatus());
    }

    #[Test]
    public function updateWillUpdateExistRefundEntity(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var Refund|null $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);

        if (!$refund) {
            self::fail('Refund has not been loaded.');
        }

        $newStatus = RefundStatus::PENDING;
        $providerRefId = 'test_provider_id';
        $providerTransactionId = 'test_transaction_id';

        $refund->setStatus($newStatus);
        $refund->setProviderRefId($providerRefId);
        $refund->setProviderTransactionId($providerTransactionId);

        $this->processor->update($refund);

        /** @var Refund $verifyRefund */
        $verifyRefund = $this->em->getRepository(Refund::class)
            ->findOneBy(
                ['provider' => RefundWithStatusCreatedAndManualProviderFixture::PROVIDER]
            );

        self::assertEquals($newStatus, $verifyRefund->getStatus());
        self::assertEquals($providerRefId, $verifyRefund->getProviderRefId());
        self::assertEquals($providerTransactionId, $verifyRefund->getProviderTransactionId());
    }
}
