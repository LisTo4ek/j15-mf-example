<?php

declare(strict_types=1);

namespace App\Service\Log\Formatter;

use App\Service\Log\Dto\LogMessage;

interface FormatterInterface
{
    /**
     * @return string|array<string, mixed>|null
     */
    public function formatBody(LogMessage $message): string|array|null;
}
