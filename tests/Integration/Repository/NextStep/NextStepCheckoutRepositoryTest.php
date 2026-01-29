<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\NextStep;

use App\Repository\NextStep\NextStepCheckoutRepository;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;

final class NextStepCheckoutRepositoryTest extends KernelTestCase
{
    private ?NextStepCheckoutRepository $repository = null;

    private ?\Redis $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();
        $container = self::getContainer();

        $this->repository = $container->get(NextStepCheckoutRepository::class);
        $this->client = $container->get('snc_redis.default');
    }

    /**
     * @throws \RedisException
     */
    protected function tearDown(): void
    {
        $this->client->flushAll(false);

        $this->client = null;
        $this->repository = null;

        parent::tearDown();
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function saveWillSaveValueRedis(): void
    {
        $checkoutId = Uuid::v4()->toRfc4122();
        $contentId = Uuid::v4()->toRfc4122();

        $this->repository->save($checkoutId, $contentId);

        $result = (bool) $this->client->exists(NextStepCheckoutRepository::getDataKey($checkoutId));

        self::assertTrue($result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function findWhenValueNotExistWillReturnNull(): void
    {
        $result = $this->repository->find(Uuid::v4()->toRfc4122());

        self::assertNull($result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function findWhenValueExistWillReturnToken(): void
    {
        $checkoutId = Uuid::v4()->toRfc4122();
        $contentId = Uuid::v4()->toRfc4122();

        $this->repository->save($checkoutId, $contentId);

        $result = $this->repository->find($checkoutId);

        self::assertEquals($contentId, $result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function clearWillClearExistRequestId(): void
    {
        $checkoutId = Uuid::v4()->toRfc4122();
        $contentId = Uuid::v4()->toRfc4122();

        $this->repository->save($checkoutId, $contentId);

        $this->repository->clear($contentId);

        $result = $this->repository->find($contentId);

        self::assertNull($result);
    }
}
