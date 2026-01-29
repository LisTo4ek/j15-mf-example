<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Common\Dto;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerResultDtoTest extends TestCase
{
    #[Test]
    #[DataProvider('resultStatusDtoDataProvider')]
    public function testCreateWillCreateNewHandlerResultDtoWithPassedStatus(
        ResultStatus $status
    ): void {
        $dto = HandlerResultDto::create($status);

        self::assertInstanceOf(HandlerResultDto::class, $dto);
        self::assertEquals($status, $dto->getResultStatus());
    }

    #[Test]
    public function testCreateWillCreateNewHandlerResultDtoWithPassedObject(): void
    {
        $object = new \stdClass();
        $dto = HandlerResultDto::create(ResultStatus::OK, $object);

        self::assertInstanceOf(HandlerResultDto::class, $dto);
        self::assertEquals($object, $dto->getObject());
    }

    /**
     * @return iterable<string, array<int, ResultStatus>>
     */
    public static function resultStatusDtoDataProvider(): iterable
    {
        foreach (ResultStatus::cases() as $status) {
            yield "with status $status->name" => [
                $status,
            ];
        }
    }
}
