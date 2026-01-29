<?php

declare(strict_types=1);

namespace App\Provider\Amex\Gateway;

use App\Provider\Amex\AmexConfig;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;
use App\Provider\Amex\Http\AmexHttpClient;
use App\Provider\Amex\Request\AmexRequest;
use App\Provider\Amex\Response\AbstractAmexResponse;
use App\Provider\Amex\Response\AmexErrorResponse;
use App\Provider\Amex\Response\AmexPaymentResponse;
use App\Provider\Amex\Response\AuthenticatePayerResponse;
use App\Provider\Amex\Response\CheckGatewayResponse;
use App\Provider\Amex\Service\AmexNextStepExtractorService;
use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderBadRequestException;
use App\Provider\Common\Exception\ProviderBadResponseException;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Exception\ProviderSerializationException;
use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\Omnipay\OmnipayService;
use Omnipay\Amex\Gateway;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\ResponseInterface;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

/**
 * @property Gateway $gateway
 */
class AmexGateway extends OmnipayService
{
    protected const PROVIDER_NAME = 'Amex';

    protected const ERROR_RESPONSE_CLASS = AmexErrorResponse::class;

    public function __construct(
        AmexHttpClient $httpClient,
        AmexConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder,
        private readonly AmexNextStepExtractorService $nextStepExtractorService,
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder);
    }

    public function checkGateway(AmexRequest $request): bool
    {
        try {
            $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

            /** @var AbstractResponse $response */
            $response = $this->gateway->checkStatus($gatewayRequest)->send();

            /** @var CheckGatewayResponse|null $providerResponse */
            $providerResponse = $this->processResponse($request, $response);
        } catch (ProviderException) {
            return false;
        }

        return $providerResponse && $providerResponse->isSuccessful();
    }

    /**
     * @throws LoaderError
     * @throws ProviderBadRequestException
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function initiateAuthentication(AmexRequest $request): ?AbstractAmexResponse
    {
        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->initiateAuthentication($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws LoaderError
     * @throws ProviderBadRequestException
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function authenticatePayerGateway(AmexRequest $request): ?AbstractAmexResponse
    {
        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->authorize($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws LoaderError
     * @throws ProviderBadRequestException
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function completeAuthorize(AmexRequest $request): ?AbstractAmexResponse
    {
        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->completeAuthorize($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @throws LoaderError
     * @throws ProviderBadRequestException
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function retrieveTransactions(AmexRequest $request): ?AbstractAmexResponse
    {
        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->fetchTransactions($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }

    /**
     * @param AbstractResponse $response
     *
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     */
    protected function processResponse(ProviderRequest $request, ResponseInterface $response): ?AbstractAmexResponse
    {
        if (static::isSuccessful($response)) {
            $responseClassName = $this->getResponseClassName($request);
        } else {
            $responseClassName = static::ERROR_RESPONSE_CLASS;
        }

        /** @var AbstractAmexResponse|AuthenticatePayerResponse $providerResponse */
        $providerResponse = $this->responseBuilder->build(
            $response->getData(),
            $responseClassName
        );

        if ($providerResponse instanceof AmexErrorResponse) {
            return $providerResponse;
        }

        if ($providerResponse instanceof AmexPaymentResponse) {
            $isRedirected = $this->recognizeRedirectResponse($providerResponse);
        } else {
            $isRedirected = false;
        }

        $providerResponse->setIsRedirected($isRedirected);
        if ($isRedirected && $providerResponse instanceof AuthenticatePayerResponse) {
            $providerResponse->setRedirect($this->getRedirectContent($providerResponse));
        }

        return $providerResponse;
    }

    private function recognizeRedirectResponse(AmexPaymentResponse $response): bool
    {
        return $response->getTransaction()->getAuthenticationStatus() === AmexAuthenticationStatus::PENDING->value
            && $this->hasRedirectContent($response);
    }

    private function hasRedirectContent(AmexPaymentResponse $response): ?string
    {
        if (\is_a($response, AuthenticatePayerResponse::class, true)) {
            return $response->getAuthentication()?->getRedirect()?->getHtml();
        }

        return null;
    }

    /**
     * @param AuthenticatePayerResponse $paymentResponse
     *
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    private function getRedirectContent(AmexPaymentResponse $paymentResponse): string
    {
        return $this->nextStepExtractorService->extractNextStep($paymentResponse->getAuthentication()->getRedirect());
    }
}
