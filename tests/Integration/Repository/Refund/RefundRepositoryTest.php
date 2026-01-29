<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\Refund;

use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\Repository\Refund\Query\RefundDoctrineMutator;
use App\Repository\Refund\RefundRepository;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use App\Tests\DataFixtures\Customer\CustomerWithObjectIdExternalIdFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkAndCheckoutWithFullDataFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkAndManualProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkCreatedOneYearAgoFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusPendingAndManualProviderFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class RefundRepositoryTest extends FixtureAwareTestCase
{
    private ?RefundRepository $repository = null;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var RefundRepository $repository */
        $repository = $this->em->getRepository(Refund::class);
        $this->repository = $repository;
    }

    protected function tearDown(): void
    {
        $this->repository = null;

        parent::tearDown();
    }

    #[Test]
    public function buildMutatorWillReturnRefundDoctrineMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        self::assertInstanceOf(RefundDoctrineMutator::class, $mutator);
    }

    #[Test]
    public function fetchWithIdsFilterWhenIdsIsStringWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);
        $mutator = $mutator->withIds($refund->getId()->toRfc4122());

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Refund::class, $result);
        self::assertEquals($refund, $result[0]);
    }

    #[Test]
    public function fetchWithIdsFilterWhenIdsIsArrayWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusOkAndCheckoutWithFullDataFixture::REFERENCE);

        $mutator = $mutator->withIds([$refund->getId()->toRfc4122()]);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Refund::class, $result);
        self::assertEquals($refund, $result[0]);
    }

    #[Test]
    public function fetchWithStatusFilterWhenStatusIsEnumWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $status = RefundStatus::OK;
        $mutator = $mutator->withStatuses($status);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Refund::class, $result);

        foreach ($result as $verifyRefund) {
            self::assertEquals($status, $verifyRefund->getStatus());
        }
    }

    #[Test]
    public function fetchWithStatusFilterWhenStatusIsArrayWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $statuses = [RefundStatus::OK, RefundStatus::PENDING];
        $mutator->withStatuses($statuses);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Refund::class, $result);

        $verifyStatuses = \array_unique(
            \array_map(
                static fn (Refund $refund): RefundStatus => $refund->getStatus(),
                $result
            ),
            SORT_REGULAR
        );

        self::assertSameSize($statuses, $verifyStatuses);

        foreach ($verifyStatuses as $status) {
            self::assertContains($status, $statuses);
        }
    }

    #[Test]
    public function fetchWithExternalIdFilterWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withExternalId(CheckoutWithStatusInitializedWithFullDataFixture::REF_ID);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Refund::class, $result);

        $refund = $result[0];
        self::assertEquals(
            CheckoutWithStatusInitializedWithFullDataFixture::REF_ID,
            $refund->getCheckout()->getRefId()
        );
    }

    #[Test]
    public function fetchWithCustomerIdFilterWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withCustomerId(CustomerWithObjectIdExternalIdFixture::EXTERNAL_ID);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Refund::class, $result);

        $refund = $result[0];
        self::assertEquals(
            CustomerWithObjectIdExternalIdFixture::EXTERNAL_ID,
            $refund->getCheckout()->getCustomer()->getExternalId()
        );
    }

    #[Test]
    public function fetchWithCreatedLessThanFilterWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $createdLessThan = (new \DateTimeImmutable())->sub(new \DateInterval('P1M'));

        $mutator = $mutator->createdLessThan($createdLessThan);

        $result = $this->repository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Refund::class, $result);
        foreach ($result as $refund) {
            self::assertLessThan($createdLessThan, $refund->getCreatedAt());
        }
    }

    #[Test]
    public function fetchWithCreatedMoreThanFilterWillReturnMatchedRefunds(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $createdMoreThan = (new \DateTimeImmutable())->sub(new \DateInterval('P1M'));

        $mutator = $mutator->createdMoreThan($createdMoreThan);

        $result = $this->repository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Refund::class, $result);
        foreach ($result as $refund) {
            self::assertGreaterThan($createdMoreThan, $refund->getCreatedAt());
        }
    }
}
