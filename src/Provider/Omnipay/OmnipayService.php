<?php

declare(strict_types=1);

namespace App\Provider\Omnipay;

use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Common\Response\ProviderResponse;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\ProviderConfig;
use Omnipay\Common\AbstractGateway;
use Omnipay\Common\GatewayInterface;
use Omnipay\Common\Http\ClientInterface;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\ResponseInterface;
use Omnipay\Omnipay;

abstract class OmnipayService
{
    protected const ERROR_RESPONSE_CLASS = '';
    protected const PROVIDER_NAME = '';

    /** @var AbstractGateway */
    protected GatewayInterface $gateway;

    public function __construct(
        ClientInterface $httpClient,
        ProviderConfig $config,
        protected readonly ProviderSerializer $providerSerializer,
        protected readonly ResponseBuilder $responseBuilder,
    ) {
        /** @var AbstractGateway $gateway */
        $gateway = Omnipay::create(static::PROVIDER_NAME, $httpClient);
        $gateway->initialize($providerSerializer->serializer->toArray($config));

        $this->gateway = $gateway;
    }

    /**
     * @param array<string, mixed>|null $parameters
     */
    public function initialize(?array $parameters): void
    {
        if ($parameters) {
            $this->gateway->initialize(
                [
                    ...$this->gateway->getParameters(),
                    ...$parameters,
                ]
            );
        }
    }

    /**
     * @throws ProviderException
     */
    public function threeDSecure(ProviderRequest $request): ?ProviderResponse
    {
        if (!\method_exists($this->gateway, 'threeDSecure')) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        $response = $this->gateway->threeDSecure($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function authorize(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsAuthorize()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->authorize($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function createCard(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsCreateCard()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->createCard($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function capture(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsCapture()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->capture($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function purchase(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsPurchase()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->purchase($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function fetchTransaction(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsFetchTransaction()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->fetchTransaction($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function void(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsVoid()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->void($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws ProviderException
     */
    public function refund(ProviderRequest $request): ?ProviderResponse
    {
        if (!$this->gateway->supportsRefund()) {
            return null;
        }

        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->refund($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @param AbstractResponse $response
     *
     * @throws ProviderException
     */
    protected function processResponse(ProviderRequest $request, ResponseInterface $response): ?ProviderResponse
    {
        $responseClassName = $this->recognizeResponseClassName($request, $response);

        if (empty($responseClassName)) {
            return null;
        }

        $data = $response->getData();
        if ($data instanceof \SimpleXMLElement) {
            $data = $data->asXML() ?: '';
            $format = 'xml';
        } else {
            $format = 'json';
        }

        /** @var ProviderResponse $providerResponse */
        $providerResponse = $this->responseBuilder->build(
            $data,
            $responseClassName,
            $format
        );

        $providerResponse->setIsRedirected($response->isRedirect());

        if ($response->isRedirect()) {
            $providerResponse->setRedirect($response->getRedirectResponse()->getContent());
        }

        return $providerResponse;
    }

    protected function getResponseClassName(ProviderRequest $request): string
    {
        return \str_replace('Request', 'Response', $request::class);
    }

    protected static function isSuccessful(ResponseInterface $response): bool
    {
        return $response->isSuccessful() || $response->isRedirect();
    }

    private function recognizeResponseClassName(ProviderRequest $request, ResponseInterface $response): ?string
    {
        if (static::isSuccessful($response)) {
            $responseClassName = $this->getResponseClassName($request);
        } else {
            $responseClassName = static::ERROR_RESPONSE_CLASS;

            if (empty($responseClassName)) {
                return null;
            }
        }

        return $responseClassName;
    }
}
