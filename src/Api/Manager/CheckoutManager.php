<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Request\ApiAdminCheckoutListRequest;
use App\Api\Request\ApiAdminCheckoutVerifyRequest;
use App\Api\Request\ApiCheckoutChargeRequest;
use App\Api\Request\ApiCheckoutCreateRequest;
use App\Api\Request\ApiCheckoutUpdateRequest;
use App\Api\Response\ApiAdminCheckoutListResponse;
use App\Api\Response\ApiAdminCheckoutResponse;
use App\Api\Response\ApiAdminCheckoutVerifyResponse;
use App\Api\Response\ApiCheckoutDeleteResponse;
use App\Api\Response\ApiCheckoutResponse;
use App\Api\Response\Resource\Admin\ApiAdminCheckout;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutVerify;
use App\Api\Response\Resource\ApiCheckout;
use App\Domain\Checkout\Message\CheckoutCancelMessage;
use App\Domain\Checkout\Message\CheckoutChargeMessage;
use App\Domain\Checkout\Message\CheckoutCreateMessage;
use App\Domain\Checkout\Message\CheckoutGetListMessage;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationInitDto;
use App\Domain\CheckoutPaymentVerification\Message\InitVerificationMessage;
use App\Entity\Checkout;
use App\Entity\Enum\Provider;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ExceptionInterface;

final readonly class CheckoutManager
{
    public function __construct(
        private AutoMapperInterface $mapper,
        private MessageBusProcessor $processor,
    ) {
    }

    /**
     * @throws UnregisteredMappingException
     */
    public function infoAdminAction(Checkout $checkout): ApiAdminCheckoutResponse
    {
        $apiCheckout = $this->mapper->map($checkout, ApiAdminCheckout::class);

        return new ApiAdminCheckoutResponse($apiCheckout);
    }

    /**
     * @throws UnregisteredMappingException
     */
    public function infoAction(Checkout $checkout): ApiCheckoutResponse
    {
        $apiCheckout = $this->mapper->map($checkout, ApiCheckout::class);

        return new ApiCheckoutResponse($apiCheckout);
    }

    /**
     * @throws ConfigurationMessageBusException
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     */
    public function listAction(ApiAdminCheckoutListRequest $apiRequest): ApiAdminCheckoutListResponse
    {
        $message = $this->mapper->map($apiRequest, CheckoutGetListMessage::class);

        $paginator = $this->processor->dispatch($message);

        return $this->mapper->map($paginator, ApiAdminCheckoutListResponse::class);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws UnregisteredMappingException
     */
    public function createAction(?Checkout $checkout, ApiCheckoutCreateRequest $apiRequest): ApiCheckoutResponse
    {
        if ($checkout) {
            return $this->createApiCheckoutResponse($checkout);
        }

        $message = $this->mapper->map($apiRequest, CheckoutCreateMessage::class);

        /** @var Checkout $checkout */
        $checkout = $this->processor->dispatch($message);

        return $this->createApiCheckoutResponse($checkout, Response::HTTP_CREATED);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws UnregisteredMappingException
     */
    public function verifyAction(
        Checkout $checkout,
        ApiAdminCheckoutVerifyRequest $apiRequest,
    ): ApiAdminCheckoutVerifyResponse {
        $message = $this->mapper->mapToObject(
            $apiRequest,
            InitVerificationMessage::create($checkout)
        );

        /** @var PaymentVerificationInitDto $dto */
        $dto = $this->processor->dispatch($message);

        $apiCheckoutVerify = ApiAdminCheckoutVerify::create($dto->contentId, $dto->verificationUrl);

        return new ApiAdminCheckoutVerifyResponse($apiCheckoutVerify);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws UnregisteredMappingException
     */
    public function updateAction(Checkout $checkout, ApiCheckoutUpdateRequest $apiRequest): ApiCheckoutResponse
    {
        $message = $this->mapper->mapToObject(
            $apiRequest,
            CheckoutUpdateMessage::create(
                checkout: $checkout,
                pqId: $apiRequest->pqId,
            )
        );

        /** @var Checkout $checkout */
        $checkout = $this->processor->dispatch($message);

        return $this->createApiCheckoutResponse($checkout);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function deleteAction(Checkout $checkout): ApiCheckoutDeleteResponse
    {
        $message = CheckoutCancelMessage::create($checkout);

        $this->processor->dispatch($message);

        return new ApiCheckoutDeleteResponse();
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function chargeAction(Checkout $checkout, ApiCheckoutChargeRequest $apiRequest): ApiCheckoutResponse
    {
        $message = CheckoutChargeMessage::create(
            $checkout,
            $apiRequest->auto,
            $apiRequest->returnUrl,
            $apiRequest->validationProvider ? Provider::tryFrom($apiRequest->validationProvider) : null,
        );

        /** @var Checkout $checkout */
        $checkout = $this->processor->dispatch($message);

        return $this->createApiCheckoutResponse($checkout);
    }

    /**
     * @throws UnregisteredMappingException
     */
    private function createApiCheckoutResponse(Checkout $checkout, int $code = Response::HTTP_OK): ApiCheckoutResponse
    {
        $apiCheckout = $this->mapper->map($checkout, ApiCheckout::class);

        return new ApiCheckoutResponse($apiCheckout, $code);
    }
}
