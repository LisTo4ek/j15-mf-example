<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Paynt\Http;

use App\Service\Http\HttpClient;
use App\Tests\Mock\Provider\Paynt\Http\MockData\PayntSearchMockData;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Response;
use Mockery\Mock;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockPayntQueryHttpClient extends HttpClient
{
    /**
     * @param array<string, mixed> $options
     */
    public function send(RequestInterface $request, array $options = []): ResponseInterface
    {
        $uri = $request->getUri()->__toString();

        return match (true) {
            \str_contains($uri, 'https://eu-test.oppwa.com/v1/query') => $this->configureSearchResponse($uri),
            default => new Response()
        };
    }

    public function configureSearchResponse(string $uri): Response
    {
        foreach (PayntSearchMockData::getData() as $dataSet) {
            if (\str_contains($uri, $dataSet['merchant_transaction_id'])) {
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($dataSet['statusCode'], [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown merchant transaction id', $request);
    }
}
