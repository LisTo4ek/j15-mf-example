<?php

declare(strict_types=1);

namespace App\Service\Export\Adapter;

use App\Service\Export\Enum\Format;
use App\Service\Export\Exception\ExportUnsupportedFormatException;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class AdapterRegistry
{
    private array $adapters;

    /** @param array<AdapterInterface> $adapters */
    public function __construct(
        #[AutowireIterator(tag: AdapterInterface::TAG)]
        iterable $adapters,
    ) {
        foreach ($adapters as $adapter) {
            $this->adapters[$adapter->getFormat()->name] = $adapter;
        }
    }

    /**
     * @throws ExportUnsupportedFormatException
     */
    public function getAdapter(Format $format): AdapterInterface
    {
        return $this->adapters[$format->name] ?? throw new ExportUnsupportedFormatException();
    }
}
