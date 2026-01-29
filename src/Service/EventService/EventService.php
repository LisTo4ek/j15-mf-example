<?php

declare(strict_types=1);

namespace App\Service\EventService;

use App\Service\EventService\Exception\EventServiceBadResponseException;
use App\Service\EventService\Factory\RequestFactory;
use App\Service\EventService\Factory\ResponseFactory;
use App\Service\EventService\Http\EventHttpClient;
use App\Service\EventService\Request\CheckoutUpdatedEventServiceRequest;
use App\Service\EventService\Request\Resource\CheckoutUpdatedResource;
use App\Service\EventService\Response\CheckoutUpdatedEventServiceResponse;
use App\Service\EventService\Response\EventServiceResponse;

class EventService
{
    public function __construct(
        private readonly Config $config,
        private readonly RequestFactory $requestFactory,
        private readonly ResponseFactory $responseFactory,
        private readonly EventHttpClient $client,
    ) {
    }

    /**
     * @throws Exception\EventServiceBadRequestException
     * @throws Exception\EventServiceBadResponseException
     * @throws Exception\EventServiceHttpException
     */
    public function sendCheckoutUpdatedEvent(string $checkoutId): void
    {
        if (!$this->config->host) {
            return;
        }

        $request = CheckoutUpdatedEventServiceRequest::create(
            $this->config->host,
            CheckoutUpdatedResource::create($checkoutId)
        );

        $httpResponse = $this->client->sendRequest($this->requestFactory->createRequest($request));

        /** @var EventServiceResponse $eventResponse */
        $eventResponse = $this->responseFactory->createResponse($request, $httpResponse);
        if (!$eventResponse instanceof CheckoutUpdatedEventServiceResponse) {
            throw new EventServiceBadResponseException();
        }
    }
}
