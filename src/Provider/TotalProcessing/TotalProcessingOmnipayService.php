<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing;

use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\Omnipay\OmnipayService;
use App\Provider\TotalProcessing\Gateway\TotalProcessingGateway;
use App\Provider\TotalProcessing\Http\TotalProcessingHttpClient;
use App\Provider\TotalProcessing\Response\TotalProcessingErrorResponse;
use Omnipay\Common\Message\ResponseInterface;

/**
 * @property TotalProcessingGateway $gateway
 */
class TotalProcessingOmnipayService extends OmnipayService
{
    protected const ERROR_RESPONSE_CLASS = TotalProcessingErrorResponse::class;
    protected const PROVIDER_NAME = TotalProcessingGateway::class;

    public function __construct(
        TotalProcessingHttpClient $httpClient,
        TotalProcessingConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder);
    }

    protected static function isSuccessful(ResponseInterface $response): bool
    {
        return $response->getCode() < 400 || $response->isRedirect();
    }
}
