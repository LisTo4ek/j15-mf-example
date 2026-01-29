<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\CheckoutPaymentVerification\Service;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;

final class PaymentVerificationContentStorageTest extends KernelTestCase
{
    private ?PaymentVerificationContentStorage $service = null;
    private ?\Redis $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();
        $container = self::getContainer();

        $this->service = $container->get(PaymentVerificationContentStorage::class);
        $this->client = $container->get('snc_redis.default');
    }

    /**
     * @throws \RedisException
     */
    protected function tearDown(): void
    {
        $this->client->flushAll(false);

        $this->client = null;
        $this->service = null;

        parent::tearDown();
    }

    #[Test]
    public function testSaveWillPaymentVerificationContentDtoToStorage(): void
    {
        $contentId = Uuid::v4()->toRfc4122();
        $paymentId = 10;
        $provider = Provider::STRIPE->value;
        $returnUrl = 'test_return_url';

        $dto = PaymentVerificationContentDto::create($contentId, $paymentId, $provider, $returnUrl, null);

        $this->service->saveContent($dto);

        $verifyDto = $this->service->getContent($contentId);

        self::assertInstanceOf(PaymentVerificationContentDto::class, $verifyDto);
        self::assertEquals($paymentId, $verifyDto->paymentId);
        self::assertEquals($provider, $verifyDto->provider);
        self::assertEquals($returnUrl, $verifyDto->returnUrl);
    }

    #[Test]
    public function testClearWillClearContentInStorage(): void
    {
        $contentId = Uuid::v4()->toRfc4122();

        $dto = PaymentVerificationContentDto::create($contentId, 10, null, null, null);

        $this->service->saveContent($dto);

        $verifyDto = $this->service->getContent($contentId);

        self::assertNotEmpty($verifyDto);

        $this->service->clearContent($contentId);

        $verifyDto = $this->service->getContent($contentId);

        self::assertNull($verifyDto);
    }
}
