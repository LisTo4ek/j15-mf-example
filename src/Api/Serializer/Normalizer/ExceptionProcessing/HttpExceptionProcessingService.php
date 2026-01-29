<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Response\Resource\ApiError;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final readonly class HttpExceptionProcessingService
{
    /**
     * @param iterable<HttpExceptionProcessingInterface> $httpExceptionProcessing
     */
    public function __construct(
        #[AutowireIterator('app.api.serializer.normalizer.http_exception_processing')]
        private iterable $httpExceptionProcessing,
        #[Autowire('%kernel.debug%')]
        private bool $debug,
    ) {
    }

    /**
     * @return array{0: int, 1: array<ApiError>}
     */
    public function process(mixed $object): array
    {
        $details = null;
        [$code, $message] = $this->extractResponseParams($object);

        if ($this->debug) {
            $details = $object->toArray();
        }

        return [$code, [new ApiError($message, null, $details)]];
    }

    /**
     * @return array{0: int, 1: string}
     */
    private function extractResponseParams(mixed $object): array
    {
        foreach ($this->httpExceptionProcessing as $processor) {
            if ($processor->supports($object)) {
                return $processor->process($object);
            }
        }

        throw new \UnexpectedValueException('No processor found for given exception.');
    }
}
