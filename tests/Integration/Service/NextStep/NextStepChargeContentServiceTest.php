<?php

declare(strict_types=1);

namespace App\Tests\Integration\Service\NextStep;

use App\Repository\NextStep\NextStepCheckoutChargeContentRepository;
use App\Service\NextStep\Dto\NextStepDto;
use App\Service\NextStep\NextStepChargeContentService;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;

final class NextStepChargeContentServiceTest extends KernelTestCase
{
    private ?NextStepChargeContentService $service = null;
    private ?\Redis $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();

        $container = self::getContainer();

        $this->service = $container->get(NextStepChargeContentService::class);

        /** @var \Redis $client */
        $client = $container->get('snc_redis.default');
        $this->client = $client;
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

    /**
     * @throws \RedisException
     */
    #[Test]
    public function saveWillSaveNextStepDtoToRedis(): void
    {
        $chargeId = 876;
        $method = 'GET';
        $content = 'test_content';

        $contentId = $this->service->save($chargeId, $method, $content);

        $result = (bool) $this->client->exists(NextStepCheckoutChargeContentRepository::getDataKey($contentId));

        self::assertTrue($result);

        $dto = $this->service->find($contentId);

        self::assertInstanceOf(NextStepDto::class, $dto);
        self::assertEquals($contentId, $dto->requestId);
        self::assertEquals($chargeId, $dto->chargeId);
        self::assertEquals($method, $dto->method);
        self::assertEquals($content, $dto->content);
        self::assertEquals(0, $dto->used);
    }

    #[Test]
    public function findWhenDtoNotExistWillReturnNull(): void
    {
        $requestId = 'some_id';

        $result = $this->service->find($requestId);

        self::assertNull($result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function findWhenDtoExistWillReturnDto(): void
    {
        $contentId = Uuid::v4()->toRfc4122();
        $dto = NextStepDto::create($contentId, 10, 'some_method', 'some_content', 0);

        $this->client->set(NextStepCheckoutChargeContentRepository::getDataKey($contentId), \serialize($dto));

        $result = $this->service->find($contentId);

        self::assertEquals($dto, $result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function markUsedWillMarkUsedExistDto(): void
    {
        $contentId = Uuid::v4()->toRfc4122();
        $chargeId = 45;
        $method = 'some_test_method';
        $content = 'some_content';
        $dto = NextStepDto::create($contentId, $chargeId, $method, $content, 0);

        $this->client->set(NextStepCheckoutChargeContentRepository::getDataKey($contentId), \serialize($dto));

        $this->service->markUsed($dto);

        $result = $this->service->find($contentId);

        self::assertEquals($dto->requestId, $result->requestId);
        self::assertEquals($chargeId, $result->chargeId);
        self::assertEquals($method, $result->method);
        self::assertEquals($content, $result->content);
        self::assertEquals(1, $result->used);
    }
}
