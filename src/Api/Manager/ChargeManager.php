<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Request\ApiAdminCheckoutChargeListRequest;
use App\Api\Request\ApiAdminCheckoutChargeTotalsRequest;
use App\Api\Request\ApiChargeCaptureRequest;
use App\Api\Request\ApiChargeChargeRequest;
use App\Api\Response\ApiAdminCheckoutChargeListResponse;
use App\Api\Response\ApiAdminCheckoutChargeResponse;
use App\Api\Response\ApiAdminCheckoutChargeTotalsResponse;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutCharge;
use App\Domain\Charge\Message\AuthorizeMessage;
use App\Domain\Charge\Message\CaptureMessage;
use App\Domain\Charge\Message\CheckStatusMessage;
use App\Domain\Charge\Message\GetListMessage;
use App\Domain\Charge\Message\GetTotalsMessage;
use App\Domain\Charge\Message\VoidMessage;
use App\Domain\Helper\Money;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use Symfony\Component\Messenger\Exception\ExceptionInterface;

final readonly class ChargeManager
{
    public function __construct(
        private AutoMapperInterface $mapper,
        private MessageBusProcessor $processor,
    ) {
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function listAction(ApiAdminCheckoutChargeListRequest $apiRequest): ApiAdminCheckoutChargeListResponse
    {
        $message = $this->mapper->map($apiRequest, GetListMessage::class);

        $paginator = $this->processor->dispatch($message);

        return $this->mapper->map($paginator, ApiAdminCheckoutChargeListResponse::class);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function infoAction(CheckoutCharge $charge): ApiAdminCheckoutChargeResponse
    {
        $this->processor->dispatch(CheckStatusMessage::create($charge));

        $apiCharge = $this->mapper->map($charge, ApiAdminCheckoutCharge::class);

        return new ApiAdminCheckoutChargeResponse($apiCharge);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function authorizeAction(
        CheckoutCharge $charge,
        ApiChargeChargeRequest $apiRequest,
    ): ApiAdminCheckoutChargeResponse {
        /** @var CheckoutCharge $charge */
        $charge = $this->processor->dispatch(
            AuthorizeMessage::create(
                $charge,
                $apiRequest->returnUrl,
                $apiRequest->provider ? Provider::from($apiRequest->provider) : null
            )
        );

        $apiCharge = $this->mapper->map($charge, ApiAdminCheckoutCharge::class);

        return new ApiAdminCheckoutChargeResponse($apiCharge);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function captureAction(
        CheckoutCharge $charge,
        ApiChargeCaptureRequest $apiRequest,
    ): ApiAdminCheckoutChargeResponse {
        /** @var CheckoutCharge $charge */
        $charge = $this->processor->dispatch(
            CaptureMessage::create(
                $charge,
                $apiRequest->amount !== null
                    ? Money::toFloat($apiRequest->amount)
                    : null
            )
        );

        $apiCharge = $this->mapper->map($charge, ApiAdminCheckoutCharge::class);

        return new ApiAdminCheckoutChargeResponse($apiCharge);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function voidAction(CheckoutCharge $charge): ApiAdminCheckoutChargeResponse
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->processor->dispatch(
            VoidMessage::create($charge)
        );

        $apiCharge = $this->mapper->map($charge, ApiAdminCheckoutCharge::class);

        return new ApiAdminCheckoutChargeResponse($apiCharge);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function totalsAction(ApiAdminCheckoutChargeTotalsRequest $apiRequest): ApiAdminCheckoutChargeTotalsResponse
    {
        $message = $this->mapper->map($apiRequest, GetTotalsMessage::class);

        $result = $this->processor->dispatch($message);

        return $this->mapper->map(
            $result,
            ApiAdminCheckoutChargeTotalsResponse::class,
        );
    }
}
