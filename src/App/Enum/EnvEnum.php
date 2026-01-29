<?php

declare(strict_types=1);

namespace App\App\Enum;

enum EnvEnum: string
{
    case DEV = 'dev';
    case TEST = 'test';
    case PROD = 'prod';

    public function getFixtureGroup(): string
    {
        return match ($this) {
            self::DEV => 'dev-env',
            self::TEST => 'test-env',
            self::PROD => throw new \LogicException('No fixture group for prod env'),
        };
    }
}
