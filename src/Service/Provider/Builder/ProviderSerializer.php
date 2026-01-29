<?php

declare(strict_types=1);

namespace App\Service\Provider\Builder;

use App\Service\Provider\Builder\Dto\SerializerOptions;
use App\Service\Provider\Exception\ProviderSerializationException;
use JMS\Serializer\Naming\IdenticalPropertyNamingStrategy;
use JMS\Serializer\Serializer;
use JMS\Serializer\SerializerBuilder;

// TODO: add unit test
class ProviderSerializer
{
    public const string FORMAT_JSON = 'json';
    public const string FORMAT_XML = 'xml';

    private readonly Serializer $serializer;

    public function __construct(
        ?SerializerOptions $serializerOptions = null
    ) {
        $serializerOptions ??= new SerializerOptions();

        $serializeBuilder = SerializerBuilder::create();
        $serializeBuilder->setPropertyNamingStrategy(
            $serializerOptions->propertyNamingStrategy ?? new IdenticalPropertyNamingStrategy()
        );
        $serializeBuilder->enableEnumSupport();

        $this->serializer = $serializeBuilder->build();
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ProviderSerializationException
     */
    public function toArray(object $request): array
    {
        try {
            return $this->serializer->toArray($request);
        } catch (\Throwable $e) {
            throw new ProviderSerializationException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @param array<string, mixed>|object $request
     *
     * @throws ProviderSerializationException
     */
    public function serialize(object|array $request, string $format = self::FORMAT_JSON): string
    {
        try {
            return $this->serializer->serialize($request, $format);
        } catch (\Throwable $e) {
            throw new ProviderSerializationException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @param array<string, mixed>|string $data
     *
     * @throws ProviderSerializationException
     */
    public function deserialize(
        array|string $data,
        string $responseClass,
        string $format = self::FORMAT_JSON,
    ): object {
        try {
            if (!\class_exists($responseClass)) {
                throw new \RuntimeException('Class is not found: ' . $responseClass);
            }

            if (\is_array($data)) {
                $result = $this->serializer->fromArray($data, $responseClass);
            } else {
                $result = $this->serializer->deserialize($data, $responseClass, $format);
            }

            if (!\is_a($result, $responseClass, true)) {
                throw new \RuntimeException('Wrong object class: ' . $result::class);
            }

            return $result;
        } catch (\Throwable $e) {
            throw new ProviderSerializationException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
