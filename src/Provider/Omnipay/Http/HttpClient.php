<?php

declare(strict_types=1);

namespace App\Provider\Omnipay\Http;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\ProviderApiLogger;
use Omnipay\Common\Http\Client;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\ResponseInterface;

class HttpClient extends Client
{
    public function __construct(
        private readonly ProviderApiLogger $logger,
        private readonly string $providerProxy,
    ) {
        parent::__construct(
            new \GuzzleHttp\Client($this->configureHttpClient())
        );
    }

    /**
     * @param array<string, mixed>       $headers
     * @param array<string, mixed>|mixed $body
     *
     * @throws ClientExceptionInterface
     */
    public function request(
        mixed $method,
        mixed $uri,
        array $headers = [],
        mixed $body = null,
        mixed $protocolVersion = '1.1',
    ): ResponseInterface {
        $response = null;
        try {
            $response = parent::request($method, $uri, $headers, $body, $protocolVersion);
        } finally {
            $logRequest = new LogRequest($method, $uri, $headers, (string) $body);
            $this->logger->log(
                $logRequest,
                $response
                    ? new LogResponse(
                        $logRequest,
                        $response->getStatusCode(),
                        $response->getHeaders(),
                        $response->getBody()->getContents()
                    )
                    : null,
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

    /**
     * @return array<string, mixed>
     */
    private function configureHttpClient(): array
    {
        $config = [];

        if ($this->providerProxy) {
            $config[\GuzzleHttp\RequestOptions::PROXY] = $this->providerProxy;
            $config[\GuzzleHttp\RequestOptions::VERIFY] = false;
            $config[\GuzzleHttp\RequestOptions::DEBUG] = false;
            // Always use new connection. Avoid re-connection issues even if it's slower.
            $config['curl'] = [
                \CURLOPT_FORBID_REUSE => true,
                \CURLOPT_FRESH_CONNECT => true,
            ];
        }

        return $config;
    }
}
