<?php

declare(strict_types=1);

namespace App\Service\Export;

use App\Service\Export\Adapter\AdapterInterface;
use App\Service\Export\Adapter\AdapterRegistry;
use App\Service\Export\Data\DataSourceInterface;
use App\Service\Export\Enum\Format;
use App\Service\Export\Exception\ExportExceptionInterface;
use App\Service\Export\Exception\ExportStorageException;
use Symfony\Component\Uid\Uuid;

class ExportService
{
    private const int BATCH_SIZE = 100;
    private const int MAX_OFFSET = 10000000;

    public function __construct(
        private readonly AdapterRegistry $adapterRegistry,
        private readonly string $exportPath,
    ) {
    }

    /**
     * @throws ExportExceptionInterface
     */
    public function export(DataSourceInterface $data, Format $format, ?int $batchSize = null): string
    {
        $adapter = $this->adapterRegistry->getAdapter($format);

        $filename = $this->generateFilename($format);
        $batchSize ??= self::BATCH_SIZE;

        $adapter->start($filename);

        $this->writeHeader($data, $adapter);
        $this->writeRows($data, $adapter, $batchSize);
        $this->writeFooter($data, $adapter);

        $adapter->finish();

        return $filename;
    }

    /**
     * @throws ExportStorageException
     */
    private function writeHeader(DataSourceInterface $data, AdapterInterface $adapter): void
    {
        $header = $data->header();
        if ($header) {
            $adapter->write($header);
        }
    }

    /**
     * @throws ExportStorageException
     */
    private function writeFooter(DataSourceInterface $data, AdapterInterface $adapter): void
    {
        $footer = $data->footer();
        if ($footer) {
            $adapter->write($footer);
        }
    }

    /**
     * @throws ExportStorageException
     */
    private function writeRows(DataSourceInterface $data, AdapterInterface $adapter, int $batchSize): void
    {
        $offset = 0;
        do {
            $rows = $data->batch($offset, $batchSize);
            $empty = true;
            foreach ($rows as $row) {
                $adapter->write(
                    $data->decorate($row)
                );
                $empty = false;
            }

            $offset += $batchSize;
        } while ($offset <= self::MAX_OFFSET && !$empty);
    }

    private function generateFilename(Format $format): string
    {
        $file = Uuid::v7();
        $ext = \strtolower($format->name);

        return \sprintf('%s/%s.%s', $this->exportPath, $file, $ext);
    }
}
