<?php

declare(strict_types=1);

namespace App\Service\Log;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Formatter\FormatterInterface;
use App\Service\Log\Scrub\ScrubberInterface;
use Monolog\Level;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class HttpLogger
{
    protected const LEVEL = Level::Info;

    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly ScrubberInterface $scrubber,
        private readonly ?FormatterInterface $formatter = null,
    ) {
    }

    public function logPsr(RequestInterface $request, ResponseInterface|string|null $response): void
    {
        $logRequest = new LogRequest(
            $request->getMethod(),
            $request->getUri()->__toString(),
            $request->getHeaders(),
            $request->getBody()->__toString(),
        );

        if ($response instanceof ResponseInterface) {
            $logResponse = new LogResponse(
                $logRequest,
                $response->getStatusCode(),
                $response->getHeaders(),
                $response->getBody()->__toString(),
            );
        } else {
            $logResponse = $response;
        }

        $this->log($logRequest, $logResponse);
    }

    public function logPsrError(RequestInterface $request, ?ResponseInterface $response, ?\Throwable $reason): void
    {
        $this->logPsr($request, $response ?? $reason?->getMessage());
    }

    public function log(LogRequest $logRequest, LogResponse|string|null $logResponse): void
    {
        $this->logger->log(static::LEVEL, $this->getMessage($logRequest->url), [
            'request' => $this->prepareRequest($logRequest),
            'response' => $this->prepareResponse($logResponse),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareRequest(LogRequest $request): array
    {
        $request = $this->scrubber->scrubRequest($request);

        return [
            'method' => \strtoupper($request->method),
            'url' => $request->url,
            'headers' => $request->headers,
            'body' => $this->formatter
                ? $this->formatter->formatBody($request)
                : $request->body,
        ];
    }

    /**
     * @return array<string, mixed>|string|null
     */
    private function prepareResponse(LogResponse|string|null $response): array|string|null
    {
        if (!$response instanceof LogResponse) {
            return $response;
        }

        $response = $this->scrubber->scrubResponse($response);

        return [
            'status' => $response->status,
            'headers' => $response->headers,
            'body' => $this->formatter
                ? $this->formatter->formatBody($response)
                : $response->body,
        ];
    }

    private function getMessage(string $url): string
    {
        $parts = \parse_url($url);
        if (!$parts) {
            return $url;
        }

        $scheme = $parts['scheme'] ?? '';
        $host = $parts['host'] ?? '';
        $port = $parts['port'] ?? '';
        $path = $parts['path'] ?? '';

        return \sprintf('%s%s%s%s', $scheme ? $scheme . '://' : '', $host, $port ? ':' . $port : '', $path);
    }
}
