<?php

declare(strict_types=1);

namespace App\Api\Serializer;

abstract class SerializerGroup
{
    public const DEFAULT = 'Default';
    public const LIST = 'List';
    public const INFO = 'Info';
    public const CREATE = 'Create';
    public const UPDATE = 'Update';
}
