<?php

declare(strict_types=1);

namespace App\Service\Provider\Exception;

use Psr\Http\Message\ResponseInterface;

class ProviderErrorResponseException extends ProviderException
{
    public function __construct(
        private readonly ResponseInterface $response,
    ) {
        parent::__construct('', $this->response->getStatusCode());
    }

    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }
}
