<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\IdempotencyKey\Service;

use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Domain\IdempotencyKey\Processor\IdempotencyKeyProcessor;
use App\Domain\IdempotencyKey\Service\IdempotencyKeyService;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\IdempotencyKey;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class IdempotencyKeyServiceTest extends TestCase
{
    private IdempotencyKeyProcessor|MockObject|null $processor = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->processor = self::createMock(IdempotencyKeyProcessor::class);
    }

    protected function tearDown(): void
    {
        $this->processor = null;

        parent::tearDown();
    }

    #[Test]
    public function testCreateWillCreateNewIdempotencyKey(): void
    {
        $id = Uuid::v6();
        $entityName = IdempotencyKeyEntityName::REFUND;
        $entityId = 'test_id';

        $dto = $this->createIdempotencyKeyCreateDto(
            $id,
            $entityName,
            $entityId
        );

        $this->processor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(IdempotencyKey::class));

        $service = $this->createService();

        $result = $service->create($dto);

        self::assertInstanceOf(IdempotencyKey::class, $result);
        self::assertEquals($id, $result->getId());
        self::assertEquals($entityName, $result->getEntityName());
        self::assertEquals($entityId, $result->getEntityId());
    }

    private function createIdempotencyKeyCreateDto(
        Uuid $id,
        IdempotencyKeyEntityName $entityName,
        string $entityId,
    ): IdempotencyKeyCreateDto {
        return IdempotencyKeyCreateDto::create(
            $id,
            $entityName,
            $entityId
        );
    }

    private function createService(): IdempotencyKeyService
    {
        return new IdempotencyKeyService(
            $this->processor,
        );
    }
}
