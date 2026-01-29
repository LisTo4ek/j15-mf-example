<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\NextStep;

use App\Repository\NextStep\NextStepCheckoutContentRepository;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;

final class NextStepCheckoutContentRepositoryTest extends KernelTestCase
{
    private ?NextStepCheckoutContentRepository $repository = null;

    private ?\Redis $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();
        $container = self::getContainer();

        $this->repository = $container->get(NextStepCheckoutContentRepository::class);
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

        $contentId = $this->repository->save($checkoutId);

        $result = (bool) $this->client->exists(NextStepCheckoutContentRepository::getDataKey($contentId));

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
    public function findWhenValueExistWillReturnCheckoutId(): void
    {
        $checkoutId = Uuid::v4()->toRfc4122();

        $contentId = $this->repository->save($checkoutId);

        $result = $this->repository->find($contentId);

        self::assertEquals($checkoutId, $result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function clearWillClearExistContent(): void
    {
        $checkoutId = Uuid::v4()->toRfc4122();

        $contentId = $this->repository->save($checkoutId);

        $this->repository->clear($contentId);

        $result = $this->repository->find($contentId);

        self::assertNull($result);
    }
}
