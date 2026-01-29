<?php

declare(strict_types=1);

namespace App\Service\Export\Adapter;

use App\Service\Export\Enum\Format;
use App\Service\Export\Exception\ExportStorageException;

class CsvAdapter implements AdapterInterface
{
    private const string DELIMITER = ',';
    private const string ENCLOSURE = '"';

    /**
     * @var resource|null
     */
    private $handler = null;

    public function getFormat(): Format
    {
        return Format::CSV;
    }

    /**
     * @throws ExportStorageException
     */
    public function start(string $filename): void
    {
        try {
            $this->handler = fopen($filename, 'w') ?: null;
            $this->assertFileOpened();
        } catch (\Throwable $e) {
            throw new ExportStorageException('Cannot open file for writing', previous: $e);
        }
    }

    /**
     * @param array<string|mixed> $row
     *
     * @throws ExportStorageException
     */
    public function write(array $row): void
    {
        $this->assertFileOpened();
        fputcsv($this->handler, $row, self::DELIMITER, self::ENCLOSURE);
    }

    public function finish(): void
    {
        $this->assertFileOpened();
        fclose($this->handler);
        $this->handler = null;
    }

    /**
     * @throws ExportStorageException
     */
    private function assertFileOpened(): void
    {
        if ($this->handler === null) {
            throw new ExportStorageException('File is not opened');
        }
    }
}
