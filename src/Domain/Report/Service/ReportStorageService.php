<?php

declare(strict_types=1);

namespace App\Domain\Report\Service;

use App\Domain\Report\Exception\ReportStorageException;
use App\Service\Filesystem\FilesystemService;
use League\Flysystem\FilesystemException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class ReportStorageService
{
    private const string PREFIX = 'reports';
    private const string EXT = 'csv';

    private readonly \DateInterval $expirationInterval;

    /**
     * @throws \DateMalformedIntervalStringException
     */
    public function __construct(
        private readonly FilesystemService $filesystemService,
        #[Autowire(env: 'string:REPORTS_STORAGE')]
        private readonly string $storage,
        #[Autowire(env: 'REPORTS_DOWNLOAD_LINK_EXPIRATION_INTERVAL')]
        string $expirationInterval,
    ) {
        $this->expirationInterval = new \DateInterval($expirationInterval);
    }

    /**
     * @throws ReportStorageException
     */
    public function exists(string $code): bool
    {
        $path = $this->getFilePath($code);

        try {
            return $this->filesystemService->fileExists($this->storage, $path);
        } catch (FilesystemException $e) {
            throw new ReportStorageException('Failed to check if report stored.', previous: $e);
        }
    }

    /**
     * @throws ReportStorageException
     */
    public function upload(string $code, string $filename): void
    {
        try {
            $stream = \fopen($filename, 'rb');
            if ($stream === false) {
                throw new ReportStorageException('Failed to open file for reading.');
            }

            $this->filesystemService->writeStream($this->storage, $this->getFilePath($code), $stream);
        } catch (FilesystemException $e) {
            throw new ReportStorageException('Failed to upload file.', previous: $e);
        } catch (\Throwable $e) {
            throw new ReportStorageException('Failed to open file for reading.', previous: $e);
        }
    }

    /**
     * @throws ReportStorageException
     */
    public function getPrivateDownloadLink(string $code): string
    {
        try {
            return $this->filesystemService->temporaryUrl(
                $this->storage,
                $this->getFilePath($code),
                (new \DateTimeImmutable())->add($this->expirationInterval),
            );
        } catch (\Throwable $e) {
            throw new ReportStorageException('Link generation error.', previous: $e);
        }
    }

    private function getFilePath(string $code): string
    {
        return \sprintf('%s/%s.%s', self::PREFIX, $code, self::EXT);
    }
}
