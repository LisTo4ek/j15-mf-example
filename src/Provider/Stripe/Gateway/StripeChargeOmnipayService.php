<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Gateway;

use App\Domain\Helper\CardHolderNameHelper;
use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderBadRequestException;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Common\Response\ProviderResponse;
use App\Provider\Common\Serializer\ProviderSerializer;
use App\Provider\Omnipay\OmnipayService;
use App\Provider\Stripe\Command\CreateSourceCommand;
use App\Provider\Stripe\Http\StripeHttpClient;
use App\Provider\Stripe\Request\Resource\StripePaymentCard;
use App\Provider\Stripe\Request\StripeCreateSourceRequest;
use App\Provider\Stripe\Response\StripeCreateSourceResponse;
use App\Provider\Stripe\Response\StripeErrorResponse;
use App\Provider\Stripe\StripeConfig;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\ResponseInterface;
use Omnipay\Stripe\Gateway;

/**
 * @property Gateway $gateway
 */
class StripeChargeOmnipayService extends OmnipayService
{
    protected const string ERROR_RESPONSE_CLASS = StripeErrorResponse::class;
    protected const string PROVIDER_NAME = 'Stripe';

    public function __construct(
        StripeHttpClient $httpClient,
        StripeConfig $config,
        ProviderSerializer $providerSerializer,
        ResponseBuilder $responseBuilder,
    ) {
        parent::__construct($httpClient, $config, $providerSerializer, $responseBuilder);
    }

    public function createSource(CreateSourceCommand $command): ?StripeCreateSourceResponse
    {
        [$firstName, $lastName] = CardHolderNameHelper::extractFirstnameLastname($command->cardholderName);
        $expYear = \strlen($command->expYear) === 2 ? \sprintf('20%s', $command->expYear) : $command->expYear;
        try {
            $request = StripeCreateSourceRequest::create(
                $command->amount,
                $command->currency,
                StripePaymentCard::create(
                    $command->number,
                    $command->expMonth,
                    $expYear,
                    $command->cvv,
                    $firstName,
                    $lastName,
                    $command->email,
                )
            );

            /** @var StripeCreateSourceResponse|null $response */
            $response = $this->executeCreateSource($request);
        } catch (ProviderException) {
            return null;
        }

        if (!$response instanceof StripeCreateSourceResponse) {
            return null;
        }

        return $response;
    }

    /**
     * @throws ProviderException
     */
    protected function processResponse(ProviderRequest $request, ResponseInterface $response): ?ProviderResponse
    {
        if (static::isSuccessful($response)) {
            $responseClassName = $this->getResponseClassName($request);
        } else {
            $responseClassName = static::ERROR_RESPONSE_CLASS;

            if (empty($responseClassName)) {
                return null;
            }
        }

        return $this->responseBuilder->build(
            $response->getData(),
            $responseClassName,
        );
    }

    /**
     * @throws ProviderBadRequestException
     * @throws ProviderException
     */
    private function executeCreateSource(StripeCreateSourceRequest $request): ?ProviderResponse
    {
        $sourceRequest = $this->providerSerializer->validateAndSerialize($request);

        /** @var AbstractResponse $response */
        $response = $this->gateway->createSource($sourceRequest)->send();

        return $this->processResponse($request, $response);
    }
}
