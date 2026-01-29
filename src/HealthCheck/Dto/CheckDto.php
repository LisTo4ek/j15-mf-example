<?php

declare(strict_types=1);

namespace App\HealthCheck\Dto;

readonly class CheckDto
{
    public function __construct(
        private string $name,
        private bool $result,
        private string $message,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getResult(): bool
    {
        return $this->result;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array{message: string, name: string, result: bool}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->getName(),
            'result' => $this->getResult(),
            'message' => $this->getMessage(),
        ];
    }
}
