<?php

declare(strict_types=1);

namespace App\Provider\Common\Response;

/**
 * TODO: remove this class.
 *
 * @deprecated
 */
abstract class ProviderResponse
{
    public bool $isRedirected;

    public string $redirectContent;

    public function setIsRedirected(bool $isRedirected): static
    {
        $this->isRedirected = $isRedirected;

        return $this;
    }

    public function setRedirect(string $content): static
    {
        $this->redirectContent = $content;

        return $this;
    }
}
