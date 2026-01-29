<?php

declare(strict_types=1);

namespace App\Service\Http;

use App\Service\Http\Middleware\HttpMiddleware;
use App\Service\Log\HttpLogger;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\RequestOptions;

class HttpClientFactory implements HttpClientFactoryInterface
{
    public function create(
        HttpClientOptions $options,
        ?HttpLogger $logger,
    ): HttpClientInterface {
        $guzzleOptions = [
            RequestOptions::TIMEOUT => $options->timeout,
            RequestOptions::CONNECT_TIMEOUT => $options->connectTimeout,
            RequestOptions::HEADERS => $options->headers,
            RequestOptions::DECODE_CONTENT => true,
            RequestOptions::HTTP_ERRORS => true,
        ];

        if ($options->proxy) {
            $guzzleOptions[RequestOptions::PROXY] = $options->proxy;
            $guzzleOptions[RequestOptions::VERIFY] = false;
        }

        $guzzleOptions['curl'] = [
            // Always use new connection. Avoid re-connection issues even if it's slower.
            \CURLOPT_FORBID_REUSE => true,
            \CURLOPT_FRESH_CONNECT => true,
        ];

        $stack = HandlerStack::create();
        if ($logger) {
            $stack->push(HttpMiddleware::log($logger));
        }
        $stack->push(HttpMiddleware::rewindBody());

        $guzzleOptions['handler'] = $stack;

        return new HttpClient($guzzleOptions);
    }
}
