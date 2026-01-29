<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Dto;

use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\NextStepDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AuthorizeResultDtoTest extends TestCase
{
    /**
     * @param array<TransactionDto> $transactions
     */
    #[Test]
    #[DataProvider('providerStatusDataProvider')]
    public function testCreateWillCreateNewProviderChargedDto(
        array $transactions,
        ?ThreeDSecureStatus $threeDSecureStatus,
        ?NextStepDto $nextStep,
    ): void {
        $dto = AuthorizeResultDto::create(
            $transactions,
            $threeDSecureStatus,
            $nextStep,
        );

        self::assertInstanceOf(AuthorizeResultDto::class, $dto);
        self::assertEquals($transactions, $dto->transactions);
        self::assertEquals($threeDSecureStatus, $dto->threeDSecureStatus);
        self::assertEquals($nextStep, $dto->nextStep);
    }

    /**
     * @return iterable<string, array{array<TransactionDto>, ?ThreeDSecureStatus, ?NextStepDto}>
     */
    public static function providerStatusDataProvider(): iterable
    {
        foreach (ThreeDSecureStatus::cases() as $provider3DsStatus) {
            yield "with status $provider3DsStatus->name" => [
                [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::PENDING)],
                $provider3DsStatus,
                NextStepDto::create('some_url', 'some_method', true),
            ];
        }

        yield 'with only mandatory parameters' => [
            [new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::PENDING)],
            null,
            null,
        ];
    }
}
