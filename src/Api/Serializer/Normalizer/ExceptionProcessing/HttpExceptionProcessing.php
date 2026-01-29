<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Response\Resource\ApiError;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

#[AsTaggedItem(priority: 10)]
final readonly class HttpExceptionProcessing implements ExceptionProcessingInterface
{
    public function supports(?\Throwable $exception): bool
    {
        return \is_a($exception::class, HttpException::class, true);
    }

    public function process(?\Throwable $exception): array
    {
        if (!$exception instanceof HttpException) {
            throw new \LogicException('This normalizer only supports HttpException.');
        }

        $code = $exception->getStatusCode();

        if ($code === Response::HTTP_NOT_FOUND) {
            $message = 'Resource not found.';
        } elseif ($code === Response::HTTP_BAD_REQUEST) {
            $message = 'Bad request.';
        } else {
            $message = '';
        }

        $message = $exception->getMessage() ?: $message;

        return [$code, [new ApiError($message)]];
    }
}
