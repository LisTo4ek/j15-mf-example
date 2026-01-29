<?php

declare(strict_types=1);

namespace App\Service\Filesystem;

use League\Flysystem\FilesystemException;
use League\Flysystem\MountManager;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

readonly class FilesystemService
{
    private MountManager $manager;

    /**
     * @param iterable<FilesystemStorageInterface> $storages
     */
    public function __construct(
        #[AutowireIterator(FilesystemStorageInterface::TAG)]
        iterable $storages,
    ) {
        $filesystems = $this->getFilesystems($storages);
        $this->manager = new MountManager($filesystems);
    }

    /**
     * @throws FilesystemException
     */
    public function fileExists(string $storage, string $fileName): bool
    {
        return $this->manager->fileExists(
            $this->buildLocation($storage, $fileName)
        );
    }

    /**
     * @throws FilesystemException
     */
    public function write(string $storage, string $fileName, string $content): void
    {
        $this->manager->write(
            $this->buildLocation($storage, $fileName),
            $content,
        );
    }

    /**
     * @param resource $stream
     *
     * @throws FilesystemException
     */
    public function writeStream(string $storage, string $fileName, $stream): void
    {
        $this->manager->writeStream(
            $this->buildLocation($storage, $fileName),
            $stream,
        );
    }

    public function temporaryUrl(string $storage, string $fileName, \DateTimeInterface $expiresAt): string
    {
        return $this->manager->temporaryUrl(
            $this->buildLocation($storage, $fileName),
            $expiresAt,
        );
    }

    /**
     * @param array<FilesystemStorageInterface> $storages
     */
    private function getFilesystems(iterable $storages): array
    {
        $filesystems = [];
        foreach ($storages as $storage) {
            $filesystems[$storage->getName()] = $storage->getFilesystemOperator();
        }

        return $filesystems;
    }

    private function buildLocation(string $storage, string $fileName): string
    {
        return \sprintf('%s://%s', $storage, $fileName);
    }
}
