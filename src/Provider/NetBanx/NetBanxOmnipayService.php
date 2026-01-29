<?php

declare(strict_types=1);

namespace App\Provider\NetBanx;

use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\NetBanx\Command\FetchPaymentCommand;
use App\Provider\NetBanx\Http\NetBanxHttpClient;
use App\Provider\NetBanx\Request\FetchPaymentRequest;
use App\Provider\NetBanx\Response\NetBanxErrorResponse;
use App\Provider\NetBanx\Response\NetBanxResponse;
use App\Provider\Omnipay\OmnipayService;
use Omnipay\NetBanx\Gateway as NetBanxGateway;

/**
 * @property NetBanxGateway $gateway
 */
class NetBanxOmnipayService extends OmnipayService
{
    protected const ERROR_RESPONSE_CLASS = NetBanxErrorResponse::class;
    protected const PROVIDER_NAME = 'NetBanx';

    public function __construct(
        NetBanxHttpClient $httpClient,
        NetBanxConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder);
    }

    public function fetchPayment(FetchPaymentCommand $command): ?NetBanxResponse
    {
        $request = FetchPaymentRequest::create(
            $command->providerRefId,
            null,
            $command->startDate->format('Y'),
            $command->startDate->format('m'),
            $command->startDate->format('d'),
            $command->endDate->format('Y'),
            $command->endDate->format('m'),
            $command->endDate->format('d'),
        );

        try {
            /** @var NetBanxResponse $result */
            $result = $this->fetchTransaction($request);
        } catch (ProviderException) {
            return null;
        }

        return $result;
    }
}
