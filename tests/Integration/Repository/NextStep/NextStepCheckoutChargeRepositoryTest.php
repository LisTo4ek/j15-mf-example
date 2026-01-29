<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\NextStep;

use App\Repository\NextStep\NextStepCheckoutChargeRepository;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class NextStepCheckoutChargeRepositoryTest extends KernelTestCase
{
    private const string ID = 'test_id';
    private const string REQUEST_ID = 'test_request_id';

    private ?NextStepCheckoutChargeRepository $repository = null;

    private ?\Redis $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();
        $container = self::getContainer();

        $this->repository = $container->get(NextStepCheckoutChargeRepository::class);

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
        $this->repository = null;

        parent::tearDown();
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function saveWillSaveRequestIsRedis(): void
    {
        $this->repository->save(self::ID, self::REQUEST_ID);

        $result = (bool) $this->client->exists(NextStepCheckoutChargeRepository::getDataKey(self::ID));

        self::assertTrue($result);
    }

    #[Test]
    public function findWhenRequestIdNotExistWillReturnNull(): void
    {
        $result = $this->repository->find(self::ID);

        self::assertNull($result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function findWhenRequestIdExistWillReturnToken(): void
    {
        $this->client->set(NextStepCheckoutChargeRepository::getDataKey(self::ID), self::REQUEST_ID);

        $result = $this->repository->find(self::ID);

        self::assertEquals(self::REQUEST_ID, $result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function clearWillClearExistRequestId(): void
    {
        $this->client->set(NextStepCheckoutChargeRepository::getDataKey(self::ID), self::REQUEST_ID);

        $this->repository->clear(self::ID);

        $result = $this->repository->find(self::ID);

        self::assertNull($result);
    }
}
