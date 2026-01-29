<?php

declare(strict_types=1);

namespace App\Service\Http;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\HttpLogger;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @deprecated
 */
abstract class BaseHttpClient implements ClientInterface
{
    public function __construct(
        protected readonly ClientInterface $client,
        private readonly HttpLogger $logger
    ) {
    }

    /**
     * @throws ClientExceptionInterface
     */
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $response = null;
        try {
            $response = $this->client->sendRequest($request);
        } finally {
            $logRequest = new LogRequest(
                $request->getMethod(),
                (string) $request->getUri(),
                $request->getHeaders(),
                (string) $request->getBody()
            );
            $this->logger->log(
                $logRequest,
                $response ? new LogResponse(
                    $logRequest,
                    $response->getStatusCode(),
                    $response->getHeaders(),
                    $response->getBody()->getContents()
                ) : null,
            );

            $this->rewindBody($response);
        }

        return $response;
    }

    private function rewindBody(?ResponseInterface $response): void
    {
        if ($response?->getBody() && $response->getBody()->isSeekable()) {
            $response->getBody()->rewind();
        }
    }
}
