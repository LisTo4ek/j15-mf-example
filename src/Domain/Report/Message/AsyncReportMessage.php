<?php

declare(strict_types=1);

namespace App\Domain\Report\Message;

use App\Entity\Report;
use App\MessageBus\AsyncMessageInterface;
use App\MessageBus\LockIdMessageInterface;

abstract readonly class AsyncReportMessage implements AsyncMessageInterface, LockIdMessageInterface
{
    public function __construct(
        public int $reportId,
    ) {
    }

    public function getLockObjectId(): int
    {
        return $this->reportId;
    }

    public function getLockObjectClass(): string
    {
        return Report::class;
    }
}
