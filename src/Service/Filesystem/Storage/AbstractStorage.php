<?php

declare(strict_types=1);

namespace App\Service\Filesystem\Storage;

use App\Service\Filesystem\FilesystemStorageInterface;
use League\Flysystem\FilesystemOperator;

abstract readonly class AbstractStorage implements FilesystemStorageInterface
{
    public function __construct(
        private FilesystemOperator $filesystemOperator,
    ) {
    }

    public function getFilesystemOperator(): FilesystemOperator
    {
        return $this->filesystemOperator;
    }
}
