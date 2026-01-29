<?php

declare(strict_types=1);

namespace App\Tests\Application\Webhook\PublicPaymentVerificationController;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Entity\Enum\Provider;
use App\Tests\Application\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class InitActionTest extends FixtureAwareTestCase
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
    public function initActionWhenContentNotExistWillReturnResponseCode404(): void
    {
        $contentId = Uuid::v4()->toRfc4122();

        $this->doRequest($contentId);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function initActionWhenContentExistWillReturnVerificationCacheAndResponseCode200(): void
    {
        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                10,
                Provider::STRIPE->name,
                'test_url',
                null
            )
        );

        $this->doRequest($contentId);

        self::assertResponseIsSuccessful();
    }

    private function doRequest(string $contentId): void
    {
        $this->client->request(
            Request::METHOD_GET,
            \sprintf('/public/verify/%s', $contentId)
        );
    }
}
