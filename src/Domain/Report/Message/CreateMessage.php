<?php

declare(strict_types=1);

namespace App\Domain\Report\Message;

use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Entity\Enum\ReportType;
use App\Entity\ReportUser;
use App\MessageBus\MessageInterface;

final readonly class CreateMessage implements MessageInterface
{
    public function __construct(
        public ReportType $reportType,
        public ReportUser $user,
        public ParametersDtoInterface $parameters,
    ) {
    }
}
