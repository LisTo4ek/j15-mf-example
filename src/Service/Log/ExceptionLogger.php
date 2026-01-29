<?php

declare(strict_types=1);

namespace App\Service\Log;

use App\Api\Exception\ApiRequestValidationException;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Messenger\Exception\ValidationFailedException;

class ExceptionLogger
{
    private const array WARNING_EXCEPTIONS = [
        ApiRequestValidationException::class,
        ValidationFailedException::class,
        NotFoundHttpException::class,
    ];

    public function __construct(
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @param array<string, string|mixed> $context
     */
    public function error(\Throwable $throwable, array $context = []): void
    {
        $this->logger->log(
            self::getLevel($throwable),
            $throwable->getMessage(),
            self::getContext($throwable, $context),
        );
    }

    /**
     * @see LogLevel
     */
    private static function getLevel(\Throwable $throwable): string
    {
        foreach (self::WARNING_EXCEPTIONS as $warningClass) {
            if ($throwable instanceof $warningClass) {
                return LogLevel::WARNING;
            }
        }

        return LogLevel::ERROR;
    }

    /**
     * @param array<string, string|mixed> $context
     *
     * @return array<string, string|mixed>
     */
    private static function getContext(\Throwable $throwable, array $context = []): array
    {
        return [
            'exception' => $throwable,
            'class' => $throwable::class,
            'file' => \sprintf('%s:%s', $throwable->getFile(), $throwable->getLine()),
            ...$context,
        ];
    }
}
