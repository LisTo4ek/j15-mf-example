<?php

declare(strict_types=1);

namespace App\Service\Filesystem\Storage;

readonly class LocalStorage extends AbstractStorage
{
    private const string NAME = 'local';

    public function getName(): string
    {
        return self::NAME;
    }
}
