<?php

declare(strict_types=1);

namespace App\Provider\TestScenario;

use Symfony\Component\HttpFoundation\RequestStack;

readonly class ProviderScenarioService
{
    private const BLOCK_KEY = '_block';

    private string $blockKey;

    public function __construct(
        RequestStack $requestStack,
    ) {
        $this->blockKey = $requestStack->getMainRequest()?->get(self::BLOCK_KEY) ?? '';
    }

    public function isBlock(string $key): bool
    {
        return $this->blockKey && $this->blockKey === $key;
    }

    /**
     * @throws \RuntimeException
     */
    public function block(string $key): void
    {
        if ($this->isBlock($key)) {
            throw new \RuntimeException(sprintf('Execution was blocked by key: %s.', $key));
        }
    }
}
