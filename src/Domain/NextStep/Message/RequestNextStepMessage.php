<?php

declare(strict_types=1);

namespace App\Domain\NextStep\Message;

use App\MessageBus\MessageInterface;

final readonly class RequestNextStepMessage implements MessageInterface
{
    private function __construct(
        public string $contentId
    ) {
    }

    public static function create(string $contentId): self
    {
        return new self($contentId);
    }
}
