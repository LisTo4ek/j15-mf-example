<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminChargeController;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\TransactionStatus;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndArcPaymentsProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndNetBanxProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStripeAuthorizedFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStripeOkFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndTotalProcessingProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiAdminChargesInfoTest extends FixtureAwareTestCase
{
    #[Test]
    public function testInfoWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testInfoWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testInfoWhenCheckoutChargeNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHARGE_INFO]);
        $this->doRequest($charge->getId() + 1);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testInfoWhenCheckoutChargeFoundWillReturnResponseCode200(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHARGE_INFO]);
        $this->doRequest($charge->getId());

        self::assertResponseIsSuccessful();
    }

    #[Test]
    #[DataProvider('pendingChargeDataProvider')]
    public function testInfoWhenCheckoutChargeStatusPendingWillCheckProviderStatusAndReturnResponseCode200(
        string $fixtureClass,
        string $fixtureReference,
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHARGE_INFO]);
        $this->doRequest($charge->getId());

        self::assertResponseIsSuccessful();
    }

    #[Test]
    #[DataProvider('pendingChargeWithoutRefIdDataProvider')]
    public function testInfoWhenProviderRefIdIsNullWillCheckProviderStatusAndCode200(
        string $fixtureClass,
        string $fixtureReference,
        CheckoutChargeStatus $expectedFinalStatus,
        TransactionStatus $expectedTransactionStatus,
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHARGE_INFO]);
        $this->doRequest($charge->getId());

        self::assertResponseIsSuccessful();

        self::assertEquals($expectedFinalStatus, $charge->getStatus());

        $transaction = $charge->getTransactions()->last();

        self::assertEquals($expectedTransactionStatus, $transaction->getStatus());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function pendingChargeDataProvider(): iterable
    {
        yield 'charge with status pending and total_processing provider' => [
            ChargeWithStatusPendingAndTotalProcessingProviderFixture::class,
            ChargeWithStatusPendingAndTotalProcessingProviderFixture::REFERENCE,
        ];

        yield 'charge with status pending and stripe provider' => [
            ChargeWithStatusPendingAndStipeProviderFixture::class,
            ChargeWithStatusPendingAndStipeProviderFixture::REFERENCE,
        ];

        yield 'charge with status ok and stripe provider' => [
            ChargeWithStatusPendingAndStripeOkFixture::class,
            ChargeWithStatusPendingAndStripeOkFixture::REFERENCE,
        ];

        yield 'charge with status authorized and stripe provider' => [
            ChargeWithStatusPendingAndStripeAuthorizedFixture::class,
            ChargeWithStatusPendingAndStripeAuthorizedFixture::REFERENCE,
        ];

        yield 'charge with status pending and affirm provider' => [
            ChargeWithStatusPendingAndAffirmProviderFixture::class,
            ChargeWithStatusPendingAndAffirmProviderFixture::REFERENCE,
        ];

        yield 'charge with status pending and net_banx provider' => [
            ChargeWithStatusPendingAndNetBanxProviderFixture::class,
            ChargeWithStatusPendingAndNetBanxProviderFixture::REFERENCE,
        ];
    }

    /**
     * @return iterable<string, array{string, string, CheckoutChargeStatus, TransactionStatus}>
     */
    public static function pendingChargeWithoutRefIdDataProvider(): iterable
    {
//        yield 'charge not found in total-processing provider' => [
//            ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture::class,
//            ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture::REFERENCE,
//            CheckoutChargeStatus::CREATED,
//            TransactionStatus::CREATED,
//        ];
//
//        yield 'charge not found in paynt provider' => [
//            ChargeWithStatusPendingPayntProviderAndNotFoundTransactionFixture::class,
//            ChargeWithStatusPendingPayntProviderAndNotFoundTransactionFixture::REFERENCE,
//            CheckoutChargeStatus::CREATED,
//            TransactionStatus::CREATED,
//        ];
//
//        yield 'charge found in total-processing provider' => [
//            ChargeWithStatusPendingTotalProcessingProviderAndFoundTransactionFixture::class,
//            ChargeWithStatusPendingTotalProcessingProviderAndFoundTransactionFixture::REFERENCE,
//            CheckoutChargeStatus::AUTHORIZED,
//            TransactionStatus::SUCCESS,
//        ];
//
//        yield 'charge found in paynt provider' => [
//            ChargeWithStatusPendingPayntProviderAndFoundTransactionFixture::class,
//            ChargeWithStatusPendingPayntProviderAndFoundTransactionFixture::REFERENCE,
//            CheckoutChargeStatus::AUTHORIZED,
//            TransactionStatus::SUCCESS,
//        ];
//
//        yield 'charge not found in provider' => [
//            ChargeWithStatusPendingAndStipeAndNotFoundTransactionProviderFixture::class,
//            ChargeWithStatusPendingAndStipeAndNotFoundTransactionProviderFixture::REFERENCE,
//            CheckoutChargeStatus::PENDING,
//            TransactionStatus::PENDING,
//        ];
//
//        yield 'charge found in provider' => [
//            ChargeWithStatusPendingAndStipeAndFoundTransactionProviderFixture::class,
//            ChargeWithStatusPendingAndStipeAndFoundTransactionProviderFixture::REFERENCE,
//            CheckoutChargeStatus::AUTHORIZED,
//            TransactionStatus::SUCCESS,
//        ];
//
//        yield 'charge found in provider amex with 3DS' => [
//            ChargeWithStatusPendingAndAmexProvider3DSCardFixture::class,
//            ChargeWithStatusPendingAndAmexProvider3DSCardFixture::REFERENCE,
//            CheckoutChargeStatus::AUTHORIZED,
//            TransactionStatus::SUCCESS,
//        ];
//
//        yield 'charge found in provider amex without 3DS' => [
//            ChargeWithStatusPendingAndAmexProviderWithout3DSCardFixture::class,
//            ChargeWithStatusPendingAndAmexProviderWithout3DSCardFixture::REFERENCE,
//            CheckoutChargeStatus::AUTO_VOIDED,
//            TransactionStatus::SUCCESS,
//        ];
//
//        // TODO
//        //        yield 'charge found in provider ARC payments with 3DS' => [
//        //            ChargeWithStatusPendingAndArcPaymentsProvider3DSCardFixture::class,
//        //            ChargeWithStatusPendingAndArcPaymentsProvider3DSCardFixture::REFERENCE,
//        //            CheckoutChargeStatus::AUTHORIZED,
//        //            TransactionStatus::SUCCESS
//        //        ];

        yield 'charge found in provider ARC payments without 3DS' => [
            ChargeWithStatusPendingAndArcPaymentsProviderWithout3DSCardFixture::class,
            ChargeWithStatusPendingAndArcPaymentsProviderWithout3DSCardFixture::REFERENCE,
            CheckoutChargeStatus::AUTO_VOIDED,
            TransactionStatus::SUCCESS,
        ];
    }

    private function doRequest(int $chargeId): void
    {
        $this->client->request(
            Request::METHOD_GET,
            \sprintf('/api/admin/charges/%d', $chargeId)
        );
    }
}
