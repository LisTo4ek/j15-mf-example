<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\NextStep;

use App\Repository\NextStep\NextStepCheckoutChargeContentRepository;
use App\Service\NextStep\Dto\NextStepDto;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class NextStepCheckoutChargeContentRepositoryTest extends KernelTestCase
{
    private const string REQUEST_ID = 'test_request_id';
    private const int CHARGE_ID = 998;
    private const string METHOD = 'test_method';
    private const string CONTENT = 'test_content';

    private ?NextStepCheckoutChargeContentRepository $repository = null;

    private ?\Redis $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();
        $container = self::getContainer();

        $this->repository = $container->get(NextStepCheckoutChargeContentRepository::class);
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
    public function saveWillSaveNextStepDtoToRedis(): void
    {
        $dto = $this->createDto();

        $this->repository->save($dto);

        $result = (bool) $this->client->exists(NextStepCheckoutChargeContentRepository::getDataKey(self::REQUEST_ID));

        self::assertTrue($result);
    }

    #[Test]
    public function findWhenDtoNotExistWillReturnNull(): void
    {
        $requestId = 'some_id';

        $result = $this->repository->find($requestId);

        self::assertNull($result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function findWhenDtoExistWillReturnDto(): void
    {
        $dto = $this->createDto();

        $this->client->set(NextStepCheckoutChargeContentRepository::getDataKey(self::REQUEST_ID), \serialize($dto));

        $result = $this->repository->find(self::REQUEST_ID);

        self::assertEquals($dto, $result);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function clearWillClearExistDto(): void
    {
        $requestId = 'some_id';

        $dto = $this->createDto();

        $this->client->set(NextStepCheckoutChargeContentRepository::getDataKey(self::REQUEST_ID), \serialize($dto));

        $this->repository->clear($requestId);

        $result = $this->repository->find($requestId);

        self::assertNull($result);
    }

    private function createDto(): NextStepDto
    {
        return NextStepDto::create(self::REQUEST_ID, self::CHARGE_ID, self::METHOD, self::CONTENT, 0);
    }
}
