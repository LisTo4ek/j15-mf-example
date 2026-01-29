<?php

declare(strict_types=1);

namespace App\Service\Provider\Exception;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class ProviderHttpException extends ProviderException
{
    public function __construct(
        string $message,
        int $code,
        ?\Throwable $previous,
        private readonly ?RequestInterface $request,
        private readonly ?ResponseInterface $response,
    ) {
        parent::__construct($message . $this->getBaseUrl(), $code, $previous);
    }

    public function getRequest(): ?RequestInterface
    {
        return $this->request;
    }

    public function getResponse(): ?ResponseInterface
    {
        return $this->response;
    }

    public function isServerError(): bool
    {
        return $this->getCode() >= 500;
    }

    public function isClientError(): bool
    {
        return $this->getCode() >= 400 && $this->getCode() < 500;
    }

    private function getBaseUrl(): ?string
    {
        $uri = $this->request?->getUri();
        if (!$uri) {
            return null;
        }

        $scheme = $uri->getScheme();
        $host = $uri->getHost();
        $port = $uri->getPort() ? ':' . $uri->getPort() : '';
        $path = $uri->getPath();

        return \sprintf(' [%s://%s%s%s]', $scheme, $host, $port, $path);
    }
}
