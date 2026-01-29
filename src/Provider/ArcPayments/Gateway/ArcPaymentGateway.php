<?php

declare(strict_types=1);

namespace App\Provider\ArcPayments\Gateway;

use App\Provider\Amex\Gateway\AmexGateway;
use App\Provider\ArcPayments\ArcPaymentsConfig;
use App\Provider\ArcPayments\Http\ArcPaymentsHttpClient;
use App\Provider\ArcPayments\Response\ArcPaymentsErrorResponse;
use App\Provider\ArcPayments\Service\ArcPaymentsNextStepExtractorService;
use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderBadRequestException;
use App\Provider\Common\Exception\ProviderBadResponseException;
use App\Provider\Common\Exception\ProviderSerializationException;
use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Common\Response\ProviderResponse;
use App\Provider\Common\Serializer\ProviderSerializer;
use Omnipay\Common\Message\AbstractResponse;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class ArcPaymentGateway extends AmexGateway
{
    protected const ERROR_RESPONSE_CLASS = ArcPaymentsErrorResponse::class;

    public function __construct(
        ArcPaymentsHttpClient $httpClient,
        ArcPaymentsConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder,
        ArcPaymentsNextStepExtractorService $nextStepExtractorService,
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder, $nextStepExtractorService);
    }

    /**
     * @throws SyntaxError
     * @throws ProviderBadRequestException
     * @throws RuntimeError
     * @throws LoaderError
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     */
    public function purchase(ProviderRequest $request): ?ProviderResponse
    {
        $gatewayRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->purchase($gatewayRequest)->send();

        return $this->processResponse($request, $response);
    }
}
