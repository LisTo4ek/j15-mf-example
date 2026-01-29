<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Request\ApiPointsCreateRequest;
use App\Api\Request\ApiPointsListRequest;
use App\Api\Request\ApiPointsUpdateRequest;
use App\Api\Response\ApiPointsListResponse;
use App\Api\Response\ApiPointsResponse;
use App\Api\Response\Resource\ApiPoints;
use App\Domain\Points\Message\PointsCreateMessage;
use App\Domain\Points\Message\PointsGetListMessage;
use App\Domain\Points\Message\PointsUpdateMessage;
use App\Entity\Points;
use AutoMapperPlus\AutoMapper;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;

/**
 * @property AutoMapper $mapper
 */
final readonly class PointsManager
{
    public function __construct(
        private AutoMapperInterface $mapper,
        private MessageBusProcessor $processor,
    ) {
    }

    /**
     * @throws UnregisteredMappingException
     */
    public function infoAction(Points $points): ApiPointsResponse
    {
        $apiPoints = $this->mapper->map($points, ApiPoints::class);

        return new ApiPointsResponse($apiPoints);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function listAction(ApiPointsListRequest $apiRequest): ApiPointsListResponse
    {
        $message = $this->mapper->map($apiRequest, PointsGetListMessage::class);

        $paginator = $this->processor->dispatch($message);

        return $this->mapper->map($paginator, ApiPointsListResponse::class);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function createAction(ApiPointsCreateRequest $apiRequest): ApiPointsResponse
    {
        $message = $this->mapper->map($apiRequest, PointsCreateMessage::class);

        $points = $this->processor->dispatch($message);

        $apiPoints = $this->mapper->map($points, ApiPoints::class);

        return new ApiPointsResponse($apiPoints);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function updateAction(Points $points, ApiPointsUpdateRequest $apiRequest): ApiPointsResponse
    {
        $message = $this->mapper->map($apiRequest, PointsUpdateMessage::class, ['points' => $points]);

        $points = $this->processor->dispatch($message);

        $apiPoints = $this->mapper->map($points, ApiPoints::class);

        return new ApiPointsResponse($apiPoints);
    }
}
