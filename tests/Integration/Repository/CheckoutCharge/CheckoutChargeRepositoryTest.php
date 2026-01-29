<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedTypeCardValidationFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTypeClientVerificationFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusFailedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndTotalProcessingProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndManualProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeProviderFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class CheckoutChargeRepositoryTest extends FixtureAwareTestCase
{
    #[Test]
    public function buildMutatorWillReturnCheckoutChargeDoctrineMutator(): void
    {
        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        self::assertInstanceOf(CheckoutChargeDoctrineMutator::class, $mutator);
    }

    #[Test]
    public function fetchWithExternalIdFilterWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusFailedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $refId = ChargeWithStatusPendingAndStipeProviderFixture::PROVIDER_REF_ID;
        $mutator->withProviderRefId($refId);

        $result = $chargeRepository->fetch($mutator);

        self::assertCount(1, $result);

        $verifyCharge = \reset($result);

        self::assertInstanceOf(CheckoutCharge::class, $verifyCharge);
        self::assertEquals($refId, $verifyCharge->getProviderRefId());
    }

    #[Test]
    public function fetchOneWithExternalIdFilterWillReturnMatchedCharge(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusFailedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $refId = ChargeWithStatusFailedAndStipeProviderFixture::PROVIDER_REF_ID;
        $mutator->withProviderRefId($refId);

        $verifyCharge = $chargeRepository->fetchOne($mutator);

        self::assertInstanceOf(CheckoutCharge::class, $verifyCharge);
        self::assertEquals($refId, $verifyCharge->getProviderRefId());
    }

    #[Test]
    public function fetchWithProviderFilterWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusFailedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $provider = Provider::STRIPE;
        $mutator->withProvider($provider);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);

        foreach ($result as $verifyCharge) {
            self::assertEquals($provider, $verifyCharge->getProvider());
        }
    }

    #[Test]
    public function fetchWithStatusFilterWhenStatusIsEnumWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusFailedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $status = CheckoutChargeStatus::PENDING;
        $mutator->withStatuses($status);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);

        foreach ($result as $verifyCharge) {
            self::assertEquals($status, $verifyCharge->getStatus());
        }
    }

    #[Test]
    public function fetchWithStatusFilterWhenStatusIsArrayWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(ChargeWithStatusPendingAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusFailedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $statuses = [CheckoutChargeStatus::PENDING, CheckoutChargeStatus::FAILED];
        $mutator->withStatuses($statuses);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);

        $verifyStatuses = \array_unique(
            \array_map(
                static fn (CheckoutCharge $charge): CheckoutChargeStatus => $charge->getStatus(),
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
    public function fetchWithTypeFilterWhenTypeIsEnumWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndTypeClientVerificationFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedTypeCardValidationFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $type = CheckoutChargeType::CARD_VALIDATION;
        $mutator->withTypes($type);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);

        foreach ($result as $verifyCharge) {
            self::assertEquals($type, $verifyCharge->getType());
        }
    }

    #[Test]
    public function fetchWithTypeFilterWhenTypeIsArrayWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndTypeClientVerificationFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedTypeCardValidationFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $types = [CheckoutChargeType::PAYMENT, CheckoutChargeType::VERIFICATION];
        $mutator->withTypes($types);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);

        $verifyTypes = \array_unique(
            \array_map(
                static fn (CheckoutCharge $charge): CheckoutChargeType => $charge->getType(),
                $result
            ),
            SORT_REGULAR
        );

        self::assertSameSize($types, $verifyTypes);

        foreach ($verifyTypes as $type) {
            self::assertContains($type, $types);
        }
    }

    /**
     * @throws \DateInvalidOperationException
     */
    #[Test]
    public function fetchWithAuthorizedLessThanFilterWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedAndAffirmProviderFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedTypeCardValidationFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndAffirmProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $authorizedLessThan = (new \DateTimeImmutable())->sub(new \DateInterval('P1M'));

        $mutator = $mutator->authorizedLessThan($authorizedLessThan);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);
        foreach ($result as $charge) {
            self::assertLessThan($authorizedLessThan, $charge->getAuthorizedAt());
        }
    }

    /**
     * @throws \DateInvalidOperationException
     */
    #[Test]
    public function fetchWithCapturedLessThanFilterWillReturnMatchedCharges(): void
    {
        $this->addFixture(ChargeWithStatusOkAndAffirmProviderFixture::class);
        $this->addFixture(ChargeWithStatusOkAndStipeProviderFixture::class);
        $this->addFixture(ChargeWithStatusOkAndTotalProcessingProviderFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndAffirmProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutChargeRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(CheckoutCharge::class);

        $mutator = $chargeRepository->buildMutator();

        $capturedLessThan = (new \DateTimeImmutable())->sub(new \DateInterval('P1M'));

        $mutator = $mutator->capturedLessThan($capturedLessThan);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(CheckoutCharge::class, $result);
        foreach ($result as $charge) {
            self::assertLessThan($capturedLessThan, $charge->getCapturedAt());
        }
    }
}
