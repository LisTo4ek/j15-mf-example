<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\NextStep\Dto;

use App\Domain\Common\Dto\ResultStatus;
use App\Domain\NextStep\Dto\NextStepResultDto;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NextStepResultDtoTest extends TestCase
{
    #[Test]
    #[DataProvider('resultStatusDataProvider')]
    public function createWillCreateNextStepResultDto(
        ResultStatus $resultStatus
    ): void {
        $method = 'some_method';
        $redirectUrl = 'some_url';
        $content = 'some_content';
        $status = 'some_status';

        $result = NextStepResultDto::create($resultStatus, $method, $redirectUrl, $content, $status);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals($resultStatus, $result->resultStatus);
        self::assertEquals($method, $result->method);
        self::assertEquals($redirectUrl, $result->redirectUrl);
        self::assertEquals($content, $result->content);
        self::assertEquals($status, $result->status);
    }

    #[Test]
    #[DataProvider('resultStatusDataProvider')]
    public function createWithDefaultValuesWillCreateNextStepResultDto(
        ResultStatus $resultStatus
    ): void {
        $result = NextStepResultDto::create($resultStatus);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals($resultStatus, $result->resultStatus);
        self::assertNull($result->method);
        self::assertNull($result->redirectUrl);
        self::assertNull($result->content);
        self::assertNull($result->status);
    }

    /**
     * @return iterable<string, array<int, ResultStatus>>
     */
    public static function resultStatusDataProvider(): iterable
    {
        foreach (ResultStatus::cases() as $resultStatus) {
            yield "with status $resultStatus->name" => [
                $resultStatus,
            ];
        }
    }
}
