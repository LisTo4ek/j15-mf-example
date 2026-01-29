<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\Checkout;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\Checkout\Query\CheckoutDoctrineMutator;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCanceledAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedCreatedOneYearAgoFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyEurFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithAmexProviderAnd3DSCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class CheckoutRepositoryTest extends FixtureAwareTestCase
{
    #[Test]
    public function buildMutatorWillReturnCheckoutDoctrineMutator(): void
    {
        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        self::assertInstanceOf(CheckoutDoctrineMutator::class, $mutator);
    }

    #[Test]
    public function fetchWithIdsFilterWhenIdsIsUuidWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedAndCurrencyUsdFixture::REFERENCE);
        $mutator = $mutator->withIds($checkout->getId());

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        self::assertEquals($checkout, $result[0]);
    }

    #[Test]
    public function fetchWithIdsFilterWhenIdsIsStringWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedAndCurrencyUsdFixture::REFERENCE);
        $mutator = $mutator->withIds($checkout->getId()->toRfc4122());

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        self::assertEquals($checkout, $result[0]);
    }

    #[Test]
    public function fetchWithIdsFilterWhenIdsIsArrayWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedAndCurrencyUsdFixture::REFERENCE);

        $mutator = $mutator->withIds([$checkout->getId()->toRfc4122()]);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        self::assertEquals($checkout, $result[0]);
    }

    #[Test]
    public function fetchWithStatusFilterWhenStatusIsEnumWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        $status = CheckoutStatus::PENDING;
        $mutator = $mutator->withStatuses($status);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);

        foreach ($result as $verifyCheckout) {
            self::assertEquals($status, $verifyCheckout->getStatus());
        }
    }

    #[Test]
    public function fetchWithStatusFilterWhenStatusIsArrayWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        $statuses = [CheckoutStatus::OK, CheckoutStatus::PENDING, CheckoutStatus::CREATED];
        $mutator->withStatuses($statuses);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);

        $verifyStatuses = \array_unique(
            \array_map(
                static fn (Checkout $checkout): CheckoutStatus => $checkout->getStatus(),
                $result
            ),
            SORT_REGULAR
        );

        self::assertSameSize($statuses, $verifyStatuses);

        foreach ($verifyStatuses as $status) {
            self::assertContains($status, $statuses);
        }
    }

    /**
     * @throws \DateInvalidOperationException
     */
    #[Test]
    public function fetchWithUpdatedLateThanFilterWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        $updatedAt = (new \DateTimeImmutable())->sub(new \DateInterval('P6M'));
        $mutator = $mutator->updatedLessThan($updatedAt);

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);

        foreach ($result as $checkout) {
            self::assertLessThan($updatedAt, $checkout->getUpdatedAt());
        }
    }

    #[Test]
    public function fetchWithExternalIdFilterWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);
        $mutator = $mutator->withReferenceId($checkout->getRefId());

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        self::assertEquals($checkout, $result[0]);
    }

    #[Test]
    public function fetchWithCustomerIdFilterWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusCanceledAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE);
        $mutator = $mutator->withCustomerId($checkout->getCustomer()->getExternalId());

        $result = $chargeRepository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        self::assertEquals($checkout, $result[0]);
    }

    /**
     * @throws \DateInvalidOperationException
     */
    #[Test]
    public function fetchWithCreatedLessThanFilterWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        $createdLessThan = (new \DateTimeImmutable())->sub(new \DateInterval('P1M'));

        $mutator = $mutator->createdLessThan($createdLessThan);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            self::assertLessThan($createdLessThan, $checkout->getCreatedAt());
        }
    }

    /**
     * @throws \DateInvalidOperationException
     */
    #[Test]
    public function fetchWithCreatedMoreThanFilterWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $mutator = $chargeRepository->buildMutator();

        $createdMoreThan = (new \DateTimeImmutable())->sub(new \DateInterval('P1M'));

        $mutator = $mutator->createdMoreThan($createdMoreThan);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            self::assertGreaterThan($createdMoreThan, $checkout->getCreatedAt());
        }
    }

    #[Test]
    public function fetchWithProvidersFilterWhenFilterIsArrayOfStringWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture::class);
        $this->addFixture(ChargeWithStatusOkAndAffirmProviderFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $provider = Provider::ARC_PAYMENTS;
        $mutator = $chargeRepository->buildMutator()
            ->withProviders([$provider->value]);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            foreach ($checkout->getCharges() as $charge) {
                self::assertSame($provider, $charge->getProvider());
            }
        }
    }

    #[Test]
    public function fetchWithProvidersFilterWhenFilterIsArrayOfEnumWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture::class);
        $this->addFixture(ChargeWithStatusOkAndAffirmProviderFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $provider = Provider::ARC_PAYMENTS;
        $mutator = $chargeRepository->buildMutator()
            ->withProviders([$provider]);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            foreach ($checkout->getCharges() as $charge) {
                self::assertSame($provider, $charge->getProvider());
            }
        }
    }

    #[Test]
    public function fetchWithCurrencyFilterWhenFilterIsStringWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyEurFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $currency = Currency::EUR;
        $mutator = $chargeRepository->buildMutator()
            ->withCurrency($currency);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            self::assertSame($currency, $checkout->getCurrency());
        }
    }

    #[Test]
    public function fetchWithCurrencyFilterWhenFilterIsEnumWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyEurFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $currency = Currency::EUR;
        $mutator = $chargeRepository->buildMutator()
            ->withCurrency($currency);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            self::assertSame($currency, $checkout->getCurrency());
        }
    }

    #[Test]
    public function fetchWithFlowTypeFilterWhenFilterIsStringWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyEurFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $flowType = CheckoutFlowType::B2B;
        $mutator = $chargeRepository->buildMutator()
            ->withFlowType($flowType->value);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            self::assertSame($flowType, $checkout->getFlowType());
        }
    }

    #[Test]
    public function fetchWithFlowTypeFilterWhenFilterIsEnumWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyEurFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $flowType = CheckoutFlowType::B2B;
        $mutator = $chargeRepository->buildMutator()
            ->withFlowType($flowType);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            self::assertSame($flowType, $checkout->getFlowType());
        }
    }

    #[Test]
    public function fetchWithPaymentOptionsFilterWhenFilterIsStringWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutPaymentWithAmexProviderAnd3DSCardFixture::class);
        $this->addFixture(CheckoutPaymentWithPaymentOptionAffirmFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $paymentOption = PaymentOption::AFFIRM;
        $mutator = $chargeRepository->buildMutator()
            ->withPaymentOptions([$paymentOption->value]);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            foreach ($checkout->getPayments() as $checkoutPayment) {
                self::assertSame($paymentOption, $checkoutPayment->getPaymentOption());
            }
        }
    }

    #[Test]
    public function fetchWithPaymentOptionsFilterWhenFilterIsEnumWillReturnMatchedCheckouts(): void
    {
        $this->addFixture(CheckoutPaymentWithAmexProviderAnd3DSCardFixture::class);
        $this->addFixture(CheckoutPaymentWithPaymentOptionAffirmFixture::class);
        $this->executeFixtures();

        /** @var CheckoutRepository $chargeRepository */
        $chargeRepository = $this->em->getRepository(Checkout::class);

        $paymentOption = PaymentOption::AFFIRM;
        $mutator = $chargeRepository->buildMutator()
            ->withPaymentOptions([$paymentOption]);

        $result = $chargeRepository->fetch($mutator);

        self::assertNotEmpty($result);
        self::assertContainsOnlyInstancesOf(Checkout::class, $result);
        foreach ($result as $checkout) {
            foreach ($checkout->getPayments() as $checkoutPayment) {
                self::assertSame($paymentOption, $checkoutPayment->getPaymentOption());
            }
        }
    }
}
