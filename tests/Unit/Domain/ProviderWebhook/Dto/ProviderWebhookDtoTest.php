<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Dto;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Entity\Enum\ObjectType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProviderWebhookDtoTest extends TestCase
{
    #[Test]
    #[DataProvider('providerWebhookDtoObjectStatusDataProvider')]
    public function createWillCreateNewProviderWebhookDtoWithPassedStatus(
        ObjectType $objectType
    ): void {
        $externalId = 'test_external_id';
        $transactionId = 'test_transaction_id';
        $dto = ProviderWebhookDto::create($externalId, $transactionId, $objectType);

        self::assertInstanceOf(ProviderWebhookDto::class, $dto);
        self::assertEquals($externalId, $dto->externalId);
        self::assertEquals($transactionId, $dto->transactionId);
        self::assertEquals($objectType, $dto->objectType);
    }

    /**
     * @return iterable<string, array<int, ObjectType>>
     */
    public static function providerWebhookDtoObjectStatusDataProvider(): iterable
    {
        foreach (ObjectType::cases() as $objectType) {
            yield "with object type $objectType->name" => [
                $objectType,
            ];
        }
    }
}
