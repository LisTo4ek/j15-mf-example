<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\IdempotencyKey\Processor;

use App\Domain\IdempotencyKey\Processor\IdempotencyKeyProcessor;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\IdempotencyKey;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Uid\Uuid;

final class IdempotencyKeyProcessorTest extends FixtureAwareTestCase
{
    private ?IdempotencyKeyProcessor $processor = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->processor = self::getContainer()->get(IdempotencyKeyProcessor::class);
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
        $entityName = IdempotencyKeyEntityName::CHECKOUT;
        $entityId = 'some_id';

        $idempotencyKey = new IdempotencyKey($id, $entityName, $entityId);

        $this->processor->create($idempotencyKey);

        $idempotencyKeyRepository = $this->em->getRepository(IdempotencyKey::class);

        $checkIdempotencyKey = $idempotencyKeyRepository->find($id);

        self::assertInstanceOf(IdempotencyKey::class, $checkIdempotencyKey);
        self::assertEquals($id, $checkIdempotencyKey->getId());
        self::assertEquals($entityName, $checkIdempotencyKey->getEntityName());
        self::assertEquals($entityId, $checkIdempotencyKey->getEntityId());
    }
}
