<?php

declare(strict_types=1);

namespace App\Provider\Paynt;

use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\Paynt\Http\PayntHttpClient;
use App\Provider\TotalProcessing\TotalProcessingOmnipayService;

class PayntTerminalOmnipayService extends TotalProcessingOmnipayService
{
    public function __construct(
        PayntHttpClient $httpClient,
        PayntTerminalConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder);
    }
}
