<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Gateway;

use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\Omnipay\OmnipayService;
use App\Provider\Stripe\Http\StripeHttpClient;
use App\Provider\Stripe\Request\StripeCancelRequest;
use App\Provider\Stripe\Request\StripeFetchTransactionRequest;
use App\Provider\Stripe\Request\StripeSearchRequest;
use App\Provider\Stripe\Response\StripeErrorResponse;
use App\Provider\Stripe\Response\StripeResponse;
use App\Provider\Stripe\Service\StripeNextStepExtractor;
use App\Provider\Stripe\StripeConfig;
use Omnipay\Common\Message\ResponseInterface;
use Omnipay\Stripe\Message\PaymentIntents\Response;
use Stripe\PaymentIntent;

/**
 * @property StripePaymentIntentGateway $gateway
 */
class StripePaymentIntentOmnipayService extends OmnipayService
{
    protected const string ERROR_RESPONSE_CLASS = StripeErrorResponse::class;
    protected const string PROVIDER_NAME = StripePaymentIntentGateway::class;

    public function __construct(
        StripeHttpClient $httpClient,
        StripeConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder,
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder);
    }

    /**
     * @throws ProviderException
     */
    public function createCard(ProviderRequest $request): ?StripeResponse
    {
        $cardRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var Response $response */
        $response = $this->gateway->createCard($cardRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function fetchPaymentIntent(StripeFetchTransactionRequest $request): ?StripeResponse
    {
        $fetchRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var Response $response */
        $response = $this->gateway->fetchPaymentIntent($fetchRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function cancel(StripeCancelRequest $request): ?StripeResponse
    {
        $cancelRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var Response $response */
        $response = $this->gateway->cancel($cancelRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function search(StripeSearchRequest $request): ?StripeResponse
    {
        $searchRequest = $this->providerSerializer->validateAndSerialize($request);

        $response = $this->gateway->search($searchRequest)->send();

        $response = new Response(
            $response->getRequest(),
            \json_encode($response->getData()['data'][0] ?? ['error' => ['message' => 'Not found']])
        );

        return $this->processResponse($request, $response);
    }

    /**
     * @param Response $response
     *
     * @throws ProviderException
     */
    protected function processResponse(ProviderRequest $request, ResponseInterface $response): ?StripeResponse
    {
        $object = $response->getData()['object'] ?? null;
        if ($object === 'payment_intent') {
            return $this->processPaymentIntentResponse($request, $response);
        }

        $providerResponse = parent::processResponse($request, $response);

        if (!$providerResponse instanceof StripeResponse) {
            throw new \UnexpectedValueException('Response is not an instance of StripeResponse');
        }

        return $providerResponse;
    }

    /**
     * @throws ProviderException
     */
    private function processPaymentIntentResponse(
        ProviderRequest $request,
        Response $response,
    ): StripeResponse {
        $status = $response->getStatus() ?? '';
        $isSuccessful = $status && self::checkIsStatusSuccessful($status);
        $isRedirected = self::isRedirected($status, $response->getData());

        if ($isSuccessful || $isRedirected) {
            return $this->processSuccessResponse($request, $response, $isRedirected);
        }

        $providerResponse = $this->responseBuilder->build(
            $response->getData(),
            self::ERROR_RESPONSE_CLASS,
        );

        if (!$providerResponse instanceof StripeErrorResponse) {
            throw new \UnexpectedValueException('Response is not an instance of StripeErrorResponse');
        }

        return $providerResponse;
    }

    /**
     * @throws ProviderException
     */
    private function processSuccessResponse(
        ProviderRequest $request,
        Response $response,
        bool $isRedirected,
    ): StripeResponse {
        $responseClassName = $this->getResponseClassName($request);
        /** @var StripeResponse $providerResponse */
        $providerResponse = $this->responseBuilder->build(
            $response->getData(),
            $responseClassName,
        );

        $providerResponse->setIsRedirected($isRedirected);

        if ($isRedirected) {
            $redirect = StripeNextStepExtractor::extractNextStep($response->getData());
            if ($redirect) {
                $providerResponse->setRedirect($redirect);
            }
        }

        return $providerResponse;
    }

    private static function checkIsStatusSuccessful(string $status): bool
    {
        return \in_array(
            $status,
            [
                PaymentIntent::STATUS_SUCCEEDED,
                PaymentIntent::STATUS_REQUIRES_CAPTURE,
                PaymentIntent::STATUS_REQUIRES_CONFIRMATION,
                PaymentIntent::STATUS_CANCELED,
            ],
            true
        );
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function isRedirected(string $status, array $data): bool
    {
        if ($status === PaymentIntent::STATUS_REQUIRES_ACTION) {
            return isset($data['next_action']['type']);
        }

        return false;
    }
}
