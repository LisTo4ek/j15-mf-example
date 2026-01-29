<?php

declare(strict_types=1);

namespace App\HealthCheck\Dto;

readonly class ResponseDto
{
    /**
     * @param array<CheckDto> $checks
     */
    public function __construct(
        private array $checks
    ) {
    }

    public function isOk(): bool
    {
        foreach ($this->checks as $check) {
            if (!$check->getResult()) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<array{message: string, name: string, result: bool}>
     */
    public function getData(): array
    {
        return \array_map(static function (CheckDto $dto): array {
            return $dto->toArray();
        }, $this->checks);
    }
}
