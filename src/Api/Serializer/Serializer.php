<?php

declare(strict_types=1);

namespace App\Api\Serializer;

use JMS\Serializer\ArrayTransformerInterface as JmsArrayTransformerInterface;
use JMS\Serializer\SerializerInterface as JmsSerializerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\SerializerInterface;

readonly class Serializer implements SerializerInterface, DenormalizerInterface
{
    public function __construct(
        private JmsSerializerInterface $serializer,
        private JmsArrayTransformerInterface $arrayTransformer,
    ) {
    }

    /**
     * @param array<string, mixed> $context
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (!\is_array($data)) {
            return $this->serializer->deserialize($data, $type, $format ?? 'json');
        }

        return $this->arrayTransformer->fromArray($data, $type);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = [],
    ): bool {
        return true;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function serialize(mixed $data, string $format, array $context = []): string
    {
        return $this->serializer->serialize($data, $format);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function deserialize(mixed $data, string $type, string $format, array $context = []): mixed
    {
        return $this->serializer->deserialize($data, $type, $format);
    }

    /**
     * @return array{json: bool}
     */
    public function getSupportedTypes(?string $format): array
    {
        return [
            'json' => true,
        ];
    }
}
