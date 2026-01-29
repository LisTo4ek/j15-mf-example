<?php

declare(strict_types=1);

namespace App\Service\Log;

use Monolog\Level;
use Psr\Log\LoggerInterface;

class CommandLogger
{
    public function __construct(
        private readonly LoggerInterface $commandLogger,
    ) {
    }

    /**
     * @param array<string|mixed> $context
     */
    public function log(string $name, array $context = []): void
    {
        $this->commandLogger->log(Level::Debug, $name, $context);
    }

    /**
     * @param array<string|int, mixed> $context
     */
    public function logException(string $name, \Throwable $throwable, array $context = []): void
    {
        $this->commandLogger->log(
            Level::Error,
            $name . ': ' . $throwable->getMessage(),
            [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'class' => $throwable::class,
                'file' => \sprintf('%s:%s', $throwable->getFile(), $throwable->getLine()),
                'context' => $context,
            ]
        );
    }
}
