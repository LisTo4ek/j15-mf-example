<?php

declare(strict_types=1);

namespace App\Tests\Mock\Service\Erp\Http;

use App\Service\Http\HttpClient;
use App\Tests\Mock\Service\Erp\Http\MockData\ErpMockData;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Promise as P;
use GuzzleHttp\Psr7\Response;
use Mockery\Mock;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockErpHttpClient extends HttpClient
{
    private const string DIRECTORY = '/Http/MockData/ResponseBody/';

    public function sendAsync(RequestInterface $request, array $options = []): PromiseInterface
    {
        return P\Create::promiseFor($this->send($request, $options));
    }

    /**
     * @param array<string, mixed> $options
     */
    public function send(RequestInterface $request, array $options = []): ResponseInterface
    {
        $method = $request->getMethod();

        return match ($method) {
            'GET' => $this->configureForGet($request),
            default => new Response(404)
        };
    }

    public function configureForGet(RequestInterface $request): ResponseInterface
    {
        $uri = (string) $request->getUri();

        foreach (ErpMockData::getData() as $dataSet) {
            if (\str_contains($uri, $dataSet['trip_id'])) {
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . self::DIRECTORY . $dataSet['bodyFile']
                );

                return new Response($dataSet['statusCode'], [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Not found', $request);
    }
}
