<?php

declare(strict_types=1);

namespace App\Service\Export\Adapter;

use App\Service\Export\Enum\Format;
use App\Service\Export\Exception\ExportStorageException;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag(AdapterInterface::TAG)]
interface AdapterInterface
{
    public const string TAG = 'app.export.adapter';

    public function getFormat(): Format;

    /**
     * @throws ExportStorageException
     */
    public function start(string $filename): void;

    /**
     * @param array<string|mixed> $row
     *
     * @throws ExportStorageException
     */
    public function write(array $row): void;

    /**
     * @throws ExportStorageException
     */
    public function finish(): void;
}
