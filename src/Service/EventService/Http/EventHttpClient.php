<?php

declare(strict_types=1);

namespace App\Service\EventService\Http;

use App\Service\AuthService\AuthService;
use App\Service\EventService\Exception\EventServiceHttpException;
use App\Service\Http\BaseHttpClient;
use App\Service\Log\EventApiLogger;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class EventHttpClient extends BaseHttpClient
{
    public function __construct(
        private readonly AuthService $tokenService,
        ClientInterface $client,
        EventApiLogger $logger,
    ) {
        parent::__construct($client, $logger);
    }

    /**
     * @throws EventServiceHttpException
     */
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        try {
            $request = $request->withAddedHeader('Content-Type', 'application/json')
                ->withAddedHeader('Accept', 'application/json')
                ->withAddedHeader(
                    'Authorization',
                    \sprintf('Bearer %s', $this->tokenService->getSessionToken())
                );

            return parent::sendRequest($request);
        } catch (ClientExceptionInterface $e) {
            throw new EventServiceHttpException($e->getMessage());
        }
    }
}
