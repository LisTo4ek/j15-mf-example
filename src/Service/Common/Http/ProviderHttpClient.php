<?php

declare(strict_types=1);

namespace App\Service\Common\Http;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\HttpLogger;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class ProviderHttpClient
{
    private const int DEFAULT_TIMEOUT = 90;

    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly HttpLogger $logger,
    ) {
    }

    /**
     * @param array<string, mixed>|string|null $data
     * @param array<string, mixed>             $options
     *
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function request(
        string $method,
        string $url,
        array|string|null $data = null,
        array $options = []
    ): ResponseInterface {
        if (!empty($data)) {
            if (\is_string($data) && $data !== '{}') {
                $options['body'] = $data;
            } elseif (\is_array($data)) {
                $options['query'] = $data;
            }
        }

        $options['timeout'] ??= self::DEFAULT_TIMEOUT;

        $response = null;
        try {
            $response = $this->client->request($method, $url, $options);
            // Do real request.
            $response->getContent();

            return $response;
        } finally {
            if ($response) {
                $this->log($response, $options);
            }
        }
    }

    /**
     * @param array<string, mixed> $options
     *
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     */
    private function log(ResponseInterface $response, array $options): void
    {
        $info = $response->getInfo();

        $logRequest = new LogRequest(
            $info['http_method'] ?? '',
            $info['url'] ?? '',
            $options['headers'] ?? [],
            $options['body'] ?? ''
        );

        $logResponse = new LogResponse(
            $logRequest,
            $response->getStatusCode(),
            $response->getHeaders(false),
            $response->getContent(false)
        );

        $this->logger->log($logRequest, $logResponse);
    }
}
