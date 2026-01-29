<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminRefundController;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\Enum\Provider;
use App\Entity\IdempotencyKey;
use App\Entity\Refund;
use App\Entity\Transaction;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndStipeProviderFixture;
use App\Tests\DataFixtures\IdempotencyKey\IdempotencyKeyRefundFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndAmexProviderFixture;
use App\Tests\DataFixtures\Transaction\TransactionCaptureSuccessFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiAdminRefundCreateTest extends FixtureAwareTestCase
{
    #[Test]
    public function createWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function createWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function createWhenUserAuthenticateButRequestIsInvalidWillReturnResponseCode412(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    #[Test]
    public function createWhenChargeNotBelongsCheckoutWillReturnResponseCode412(): void
    {
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->addFixture(ChargeWithStatusOkAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var Checkout|null $checkout */
        $checkout = $this->getReference(CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE);

        if (!$checkout) {
            self::fail('Checkout has not been load.');
        }

        /** @var CheckoutCharge|null $charge */
        $charge = $this->getReference(ChargeWithStatusOkAndStipeProviderFixture::REFERENCE);

        if (!$charge) {
            self::fail('Charge has not been load.');
        }

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest([
            'checkout_id' => $checkout->getId()->toRfc4122(),
            'charge_id' => $charge->getId(),
            'amount' => 100,
            'provider' => 'stripe',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    #[Test]
    public function createWhenCheckoutHasWrongStatusWillReturnResponseCode422(): void
    {
        $this->addFixture(CheckoutWithStatusPendingAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout|null $checkout */
        $checkout = $this->getReference(CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE);

        if (!$checkout) {
            self::fail('Checkout has not been load.');
        }

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest([
            'checkout_id' => $checkout->getId()->toRfc4122(),
            'amount' => 100,
            'provider' => 'stripe',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function createWhenAmountGreaterThanCapturedWillReturnResponseCode422(): void
    {
        $amount = 100 * TransactionCaptureSuccessFixture::AMOUNT + 1;
        $provider = 'stripe';

        $this->addFixture(TransactionCaptureSuccessFixture::class);
        $this->executeFixtures();

        /** @var Transaction|null $transaction */
        $transaction = $this->getReference(TransactionCaptureSuccessFixture::REFERENCE);
        if (!$transaction) {
            self::fail('Charge has not been load.');
        }

        $checkout = $transaction->getCharge()->getCheckout();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest([
            'checkout_id' => $checkout->getId()->toRfc4122(),
            'amount' => $amount,
            'provider' => $provider,
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function createWillCreateRefundAndReturnResponseCode200(): void
    {
        $amount = 100 * TransactionCaptureSuccessFixture::AMOUNT;
        $provider = 'stripe';

        $this->addFixture(TransactionCaptureSuccessFixture::class);
        $this->executeFixtures();

        /** @var Transaction|null $transaction */
        $transaction = $this->getReference(TransactionCaptureSuccessFixture::REFERENCE);
        if (!$transaction) {
            self::fail('Charge has not been load.');
        }

        $checkout = $transaction->getCharge()->getCheckout();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest([
            'checkout_id' => $checkout->getId()->toRfc4122(),
            'amount' => $amount,
            'provider' => $provider,
        ]);

        self::assertResponseIsSuccessful();

        $refundRepository = $this->em->getRepository(Refund::class);

        /** @var Refund|null $refund */
        $refund = $refundRepository->findOneBy(['checkout' => $checkout]);

        if (!$refund) {
            self::fail('refund has not been create.');
        }

        self::assertEquals($checkout, $refund->getCheckout());
        self::assertEquals($amount, (int) $refund->getAmount() * 100);
        self::assertEquals(Provider::from($provider), $refund->getProvider());
    }

    #[Test]
    public function createWhenPassNotExistIdempotencyKeyWillCreateIdempotencyEntity(): void
    {
        $idempotencyKey = Uuid::v6()->toRfc4122();
        $amount = 100 * TransactionCaptureSuccessFixture::AMOUNT;
        $provider = 'stripe';

        $this->addFixture(TransactionCaptureSuccessFixture::class);
        $this->executeFixtures();

        /** @var Transaction|null $transaction */
        $transaction = $this->getReference(TransactionCaptureSuccessFixture::REFERENCE);
        if (!$transaction) {
            self::fail('Charge has not been load.');
        }

        $checkout = $transaction->getCharge()->getCheckout();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest(
            [
                'checkout_id' => $checkout->getId()->toRfc4122(),
                'amount' => $amount,
                'provider' => $provider,
            ],
            [
                'HTTP_IDEMPOTENCY_KEY' => $idempotencyKey,
            ]
        );

        self::assertResponseIsSuccessful();

        $refundRepository = $this->em->getRepository(Refund::class);

        /** @var Refund $refund */
        $refund = $refundRepository->findOneBy(['checkout' => $checkout]);

        $idempotencyRepository = $this->em->getRepository(IdempotencyKey::class);
        $idempotencyKey = $idempotencyRepository->find($idempotencyKey);

        self::assertInstanceOf(IdempotencyKey::class, $idempotencyKey);
        self::assertEquals(IdempotencyKeyEntityName::REFUND, $idempotencyKey->getEntityName());
        self::assertEquals($refund->getId()->toRfc4122(), $idempotencyKey->getEntityId());
    }

    #[Test]
    public function createWhenPassExistIdempotencyKeyWillReturnExistEntity(): void
    {
        $this->addFixture(IdempotencyKeyRefundFixture::class);
        $this->addFixture(ChargeWithStatusOkAndStipeProviderFixture::class);
        $this->executeFixtures();

        $amount = 100;
        $provider = 'stripe';

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusOkAndStipeProviderFixture::REFERENCE);

        $checkout = $charge->getCheckout();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_CREATE]);
        $this->doRequest(
            [
                'checkout_id' => $checkout->getId()->toRfc4122(),
                'amount' => $amount,
                'provider' => $provider,
            ],
            [
                'HTTP_IDEMPOTENCY_KEY' => IdempotencyKeyRefundFixture::ID,
            ]
        );

        self::assertResponseIsSuccessful();

        $refundRepository = $this->em->getRepository(Refund::class);

        $refund = $refundRepository->findOneBy(['checkout' => $checkout]);
        self::assertNull($refund);

        $response = \json_decode($this->client->getResponse()->getContent(), true);

        /** @var Refund $returnedRefund */
        $returnedRefund = $this->getReference(RefundWithStatusCreatedAndAmexProviderFixture::REFERENCE);

        self::assertEquals($returnedRefund->getId()->toRfc4122(), $response['id']);
    }

    /**
     * @param array<string, mixed> $bodyParams
     * @param array<string, mixed> $server
     */
    private function doRequest(array $bodyParams = [], array $server = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            '/api/admin/refunds',
            $bodyParams,
            $server
        );
    }
}
