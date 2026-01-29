<?php

declare(strict_types=1);

namespace App\Service\Filesystem;

use League\Flysystem\FilesystemOperator;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag(FilesystemStorageInterface::TAG)]
interface FilesystemStorageInterface
{
    public const string TAG = 'app.filesystem.storage';

    public function getName(): string;

    public function getFilesystemOperator(): FilesystemOperator;
}
