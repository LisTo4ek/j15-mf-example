<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer;

use App\Api\Response\ApiErrorResponse;
use App\Api\Serializer\Normalizer\ExceptionProcessing\ExceptionProcessingService;
use JMS\Serializer\ArrayTransformerInterface;
use Symfony\Component\ErrorHandler\Exception\FlattenException;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

readonly class ApiExceptionNormalizer implements NormalizerInterface
{
    public function __construct(
        private ArrayTransformerInterface $arrayTransformer,
        private ExceptionProcessingService $exceptionProcessingService,
    ) {
    }

    /**
     * @return array<string, bool>
     */
    public function getSupportedTypes(?string $format): array
    {
        return [
            'object' => false,
            '*' => false,
            FlattenException::class => true,
        ];
    }

    /**
     * @param FlattenException $object
     * @param array<string, string|object|mixed> $context
     *
     * @return array<string|object|mixed>
     */
    public function normalize(mixed $object, ?string $format = null, array $context = []): array
    {
        [$code, $errors] = $this->exceptionProcessingService->process($object, $context['exception'] ?? null);

        $object->setStatusCode($code);

        $apiResponse = new ApiErrorResponse($code);

        foreach ($errors as $error) {
            $apiResponse->addError($error);
        }

        return $this->arrayTransformer->toArray($apiResponse);
    }

    /**
     * @param array<string, string|object|mixed> $context
     */
    public function supportsNormalization($data, ?string $format = null, array $context = []): bool
    {
        return ($format === 'json') && ($data instanceof FlattenException);
    }
}
