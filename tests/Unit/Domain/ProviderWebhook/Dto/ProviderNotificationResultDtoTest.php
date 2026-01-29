<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Dto;

use App\Domain\Common\Dto\ResultStatus;
use App\Domain\ProviderWebhook\Dto\ProviderNotificationResultDto;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProviderNotificationResultDtoTest extends TestCase
{
    #[Test]
    #[DataProvider('resultStatusDataProvider')]
    public function createWillCreateNewDto(
        ResultStatus $status
    ): void {
        $redirectUrl = 'some_redirect_url';

        $dto = ProviderNotificationResultDto::create($status, $redirectUrl);

        self::assertInstanceOf(ProviderNotificationResultDto::class, $dto);
        self::assertEquals($status, $dto->status);
        self::assertEquals($redirectUrl, $dto->redirectUrl);
    }

    /**
     * @return iterable<string, array<int, ResultStatus>>
     */
    public static function resultStatusDataProvider(): iterable
    {
        foreach (ResultStatus::cases() as $status) {
            yield "with status $status->name" => [
                $status,
            ];
        }
    }
}
