<?php

declare(strict_types=1);

namespace App\Domain\Common\Dto;

final readonly class HandlerResultDto
{
    private function __construct(
        private ResultStatus $resultStatus,
        private mixed $object,
        private ?string $message,
    ) {
    }

    public static function ok(mixed $object = null): self
    {
        return new self(ResultStatus::OK, $object, null);
    }

    public static function create(
        ResultStatus $resultStatus = ResultStatus::OK,
        mixed $object = null,
        ?string $message = null,
    ): self {
        return new self($resultStatus, $object, $message);
    }

    public function getResultStatus(): ResultStatus
    {
        return $this->resultStatus;
    }

    public function getObject(): mixed
    {
        return $this->object;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function isOk(): bool
    {
        return $this->resultStatus === ResultStatus::OK;
    }
}
