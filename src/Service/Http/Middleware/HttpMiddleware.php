<?php

declare(strict_types=1);

namespace App\Service\Http\Middleware;

use App\Service\Log\HttpLogger;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Message;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

abstract class HttpMiddleware
{
    public static function log(HttpLogger $logger): callable
    {
        return static function (callable $handler) use ($logger): callable {
            return static function (RequestInterface $request, array $options = []) use ($handler, $logger) {
                return $handler($request, $options)->then(
                    static function ($response) use ($logger, $request): ResponseInterface {
                        $logger->logPsr($request, $response);

                        return $response;
                    },
                    static function ($reason) use ($logger, $request): PromiseInterface {
                        $response = $reason instanceof RequestException ? $reason->getResponse() : null;
                        $exception = Create::exceptionFor($reason);
                        $logger->logPsrError($request, $response, $exception);

                        return Create::rejectionFor($reason);
                    }
                );
            };
        };
    }

    public static function rewindBody(): callable
    {
        return static function (callable $handler): callable {
            return static function (RequestInterface $request, array $options = []) use ($handler) {
                return $handler($request, $options)->then(
                    static function ($response): ResponseInterface {
                        Message::rewindBody($response);

                        return $response;
                    },
                    static function ($reason): PromiseInterface {
                        $response = $reason instanceof RequestException ? $reason->getResponse() : null;
                        if ($response) {
                            Message::rewindBody($response);
                        }

                        return Create::rejectionFor($reason);
                    }
                );
            };
        };
    }
}
