<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Request\ApiAdminRefundCreateRequest;
use App\Api\Request\ApiAdminRefundListRequest;
use App\Api\Response\ApiAdminRefundListResponse;
use App\Api\Response\ApiAdminRefundResponse;
use App\Api\Response\Resource\Admin\ApiAdminRefund;
use App\Domain\Refund\Message\RefundApplyMessage;
use App\Domain\Refund\Message\RefundCreateMessage;
use App\Domain\Refund\Message\RefundGetListMessage;
use App\Entity\Refund;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use Symfony\Component\HttpFoundation\Response;

final readonly class RefundManager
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
     */
    public function createAction(?Refund $refund, ApiAdminRefundCreateRequest $apiRequest): ApiAdminRefundResponse
    {
        if ($refund) {
            return $this->createApiAdminRefundResponse($refund);
        }

        $message = $this->mapper->map($apiRequest, RefundCreateMessage::class);

        /** @var Refund $refund */
        $refund = $this->processor->dispatch($message);

        return $this->createApiAdminRefundResponse($refund, Response::HTTP_CREATED);
    }

    /**
     * @throws UnregisteredMappingException
     */
    public function infoAction(Refund $refund): ApiAdminRefundResponse
    {
        return $this->createApiAdminRefundResponse($refund);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function listAction(ApiAdminRefundListRequest $apiRequest): ApiAdminRefundListResponse
    {
        $message = $this->mapper->map($apiRequest, RefundGetListMessage::class);

        $paginator = $this->processor->dispatch($message);

        return $this->mapper->map($paginator, ApiAdminRefundListResponse::class);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function applyAction(Refund $refund): ApiAdminRefundResponse
    {
        /** @var Refund $refund */
        $refund = $this->processor->dispatch(RefundApplyMessage::create($refund));

        return $this->createApiAdminRefundResponse($refund);
    }

    /**
     * @throws UnregisteredMappingException
     */
    private function createApiAdminRefundResponse(
        Refund $refund,
        int $code = Response::HTTP_OK,
    ): ApiAdminRefundResponse {
        $apiRefund = $this->mapper->map($refund, ApiAdminRefund::class);

        return new ApiAdminRefundResponse($apiRefund, $code);
    }
}
