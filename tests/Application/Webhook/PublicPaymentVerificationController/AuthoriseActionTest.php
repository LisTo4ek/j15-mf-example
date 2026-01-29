<?php

declare(strict_types=1);

namespace App\Tests\Application\Webhook\PublicPaymentVerificationController;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStripeProviderAndAmexSuccessCardFixture;
use App\Tests\DataFixtures\ProviderRule\CardVerificationViaStripeFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class AuthoriseActionTest extends FixtureAwareTestCase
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
    public function testAuthoriseActionWhenContentNotExistWillReturnResponseCode404(): void
    {
        $contentId = Uuid::v4()->toRfc4122();

        $this->doRequest($contentId);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testAuthoriseActionWhenProviderWithout3dsWillReturnCode200(): void
    {
        $this->addFixture(CardVerificationViaStripeFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndStripeProviderAndAmexSuccessCardFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndStripeProviderAndAmexSuccessCardFixture::REFERENCE);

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

        self::assertResponseIsSuccessful();

        $charges = $charge->getCheckout()->getCharges();
        $verificationCharge = null;

        foreach ($charges as $charge) {
            if (CheckoutChargeType::VERIFICATION === $charge->getType()) {
                $verificationCharge = $charge;
                break;
            }
        }

        self::assertNotEmpty($verificationCharge);
    }

    #[Test]
    public function testAuthoriseActionWhenProviderWith3dsWillReturnCode500(): void
    {
        $this->addFixture(CardVerificationViaStripeFixture::class);
        $this->addFixture(ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture::REFERENCE);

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

        self::assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);

        $charges = $charge->getCheckout()->getCharges();
        $verificationCharge = null;

        foreach ($charges as $charge) {
            if (CheckoutChargeType::VERIFICATION === $charge->getType()) {
                $verificationCharge = $charge;
                break;
            }
        }

        self::assertNotEmpty($verificationCharge);
    }

    private function doRequest(string $contentId): void
    {
        $this->client->request(
            Request::METHOD_POST,
            \sprintf('/public/verify/%s/authorise', $contentId)
        );
    }
}
