<?php

declare(strict_types=1);

namespace App\Tests\Application\Webhook\PublicPaymentVerificationController;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\ClientVerificationStatus;
use App\Entity\Enum\Provider;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeTypeVerificationWithStatusAuthorizedFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeTypeVerificationWithStatusPendingFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedTypeCardValidationFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ConfirmActionTest extends FixtureAwareTestCase
{
    private ?PaymentVerificationContentStorage $contentStorage = null;
    private ?\Redis $redis = null;

    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->contentStorage = $container->get(PaymentVerificationContentStorage::class);
        $this->redis = $container->get('snc_redis.default');
    }

    /**
     * @throws \RedisException
     */
    protected function tearDown(): void
    {
        $this->redis->flushAll(false);

        $this->redis = null;
        $this->contentStorage = null;

        parent::tearDown();
    }

    #[Test]
    public function confirmActionWhenContentNotExistWillReturnResponseCode404(): void
    {
        $contentId = Uuid::v4()->toRfc4122();

        $this->doRequest($contentId);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function confirmActionWhenRequestNotValidWillReturnResponseCode400(): void
    {
        $this->addFixture(ChargeTypeVerificationWithStatusAuthorizedFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeTypeVerificationWithStatusAuthorizedFixture::REFERENCE);

        $checkoutPayment = $charge->getCheckoutPayment();
        $provider = Provider::STRIPE->value;

        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                $checkoutPayment->getId(),
                $provider,
                'test_url',
                $charge->getId()
            )
        );

        $this->doRequest($contentId);

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    #[Test]
    public function confirmActionWhenChargeNotWithValidStatusWillReturnResponseCode422(): void
    {
        $this->addFixture(ChargeTypeVerificationWithStatusPendingFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeTypeVerificationWithStatusPendingFixture::REFERENCE);

        $checkoutPayment = $charge->getCheckoutPayment();
        $provider = Provider::STRIPE->value;

        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                $checkoutPayment->getId(),
                $provider,
                'test_url',
                $charge->getId()
            )
        );

        $this->doRequest(
            $contentId,
            ['amount' => 1.0]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function confirmActionWhenChargeTypeNotClientValidationWillReturnResponseCode422(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedTypeCardValidationFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedTypeCardValidationFixture::REFERENCE);

        $checkoutPayment = $charge->getCheckoutPayment();
        $provider = Provider::STRIPE->value;

        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                $checkoutPayment->getId(),
                $provider,
                'test_url',
                $charge->getId()
            )
        );

        $this->doRequest(
            $contentId,
            ['amount' => 1.0]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function confirmActionWhenAmountWrongWillSetClientVerificationFalseReturnResponseCode500(): void
    {
        $this->addFixture(ChargeTypeVerificationWithStatusAuthorizedFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeTypeVerificationWithStatusAuthorizedFixture::REFERENCE);

        $checkoutPayment = $charge->getCheckoutPayment();
        $provider = Provider::STRIPE->value;

        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                $checkoutPayment->getId(),
                $provider,
                'test_url',
                $charge->getId()
            )
        );

        $this->doRequest(
            $contentId,
            ['amount' => 49]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);

        self::assertEquals(ClientVerificationStatus::FAILED, $checkoutPayment->getClientVerification());
        self::assertNull($this->contentStorage->getContent($contentId));
    }

    #[Test]
    public function confirmActionWhenAmountValidWillSetClientVerificationSuccessReturnResponseCode200(): void
    {
        $this->addFixture(ChargeTypeVerificationWithStatusAuthorizedFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeTypeVerificationWithStatusAuthorizedFixture::REFERENCE);

        $checkoutPayment = $charge->getCheckoutPayment();
        $provider = Provider::STRIPE->value;

        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                $checkoutPayment->getId(),
                $provider,
                'test_url',
                $charge->getId()
            )
        );

        $this->doRequest(
            $contentId,
            ['amount' => (int) ($charge->getAmount() * 100)]
        );

        self::assertResponseIsSuccessful();

        self::assertEquals(ClientVerificationStatus::SUCCESS, $checkoutPayment->getClientVerification());
        self::assertNull($this->contentStorage->getContent($contentId));
    }

    /**
     * @param array<string, mixed> $body
     */
    private function doRequest(string $contentId, array $body = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/public/verify/%s/confirm', $contentId),
            $body
        );
    }
}
