<?php

declare(strict_types=1);

namespace App\Service\Log\Formatter;

use App\Service\Log\Dto\LogMessage;

class JsonFormatter implements FormatterInterface
{
    /**
     * @return string|array<string, mixed>|null
     */
    public function formatBody(LogMessage $message): string|array|null
    {
        return $this->tryGetJson($message->body) ?? $message->body;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function tryGetJson(string $string): ?array
    {
        $data = \json_decode($string, true);

        return \json_last_error() === JSON_ERROR_NONE ? $data : null;
    }
}
