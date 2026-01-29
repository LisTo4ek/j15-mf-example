<?php

declare(strict_types=1);

namespace App\Api\Serializer;

use JMS\Serializer\Context;
use JMS\Serializer\GraphNavigatorInterface;
use JMS\Serializer\Handler\SubscribingHandlerInterface;
use JMS\Serializer\JsonDeserializationVisitor;
use JMS\Serializer\JsonSerializationVisitor;

final class EnumHandler implements SubscribingHandlerInterface
{
    /**
     * @return array<array<string, string|int>>
     */
    public static function getSubscribingMethods(): array
    {
        return [
            [
                'direction' => GraphNavigatorInterface::DIRECTION_SERIALIZATION,
                'format' => 'json',
                'type' => 'enum',
                'method' => 'serializeEnumToJson',
            ],
            [
                'direction' => GraphNavigatorInterface::DIRECTION_DESERIALIZATION,
                'format' => 'json',
                'type' => 'enum',
                'method' => 'deserializeEnumFromJson',
            ],
        ];
    }

    /**
     * @param array<array<array<string|mixed>>> $type
     */
    public function serializeEnumToJson(
        JsonSerializationVisitor $visitor,
        \BackedEnum $data,
        array $type,
        Context $context,
    ): string|int {
        return $data->value;
    }

    /**
     * @param array<array<array<string|mixed>>> $type
     */
    public function deserializeEnumFromJson(
        JsonDeserializationVisitor $visitor,
        mixed $data,
        array $type,
        Context $context,
    ): \BackedEnum {
        $type = $type['params'][0]['name'] ?? null;
        if ($type === null || !\is_a($type, \BackedEnum::class, true)) {
            throw new \LogicException();
        }

        return $type::from($data);
    }
}
