<?php

declare(strict_types=1);

namespace App\Provider\Common\Exception;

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
        parent::__construct($message, $code, $previous);
    }

    public function getRequest(): ?RequestInterface
    {
        return $this->request;
    }

    public function getResponse(): ?ResponseInterface
    {
        return $this->response;
    }
}
