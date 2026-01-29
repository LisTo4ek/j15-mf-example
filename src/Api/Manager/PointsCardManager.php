<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Request\ApiPointsCardCreateRequest;
use App\Api\Request\ApiPointsCardUpdateRequest;
use App\Api\Response\ApiPointsCardDeleteResponse;
use App\Api\Response\ApiPointsCardListResponse;
use App\Api\Response\ApiPointsCardResponse;
use App\Api\Response\Resource\ApiPointsCard;
use App\Domain\PointsCard\Message\PointsCardCreateMessage;
use App\Domain\PointsCard\Message\PointsCardDeleteMessage;
use App\Domain\PointsCard\Message\PointsCardUpdateMessage;
use App\Entity\Points;
use App\Entity\PointsCard;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use Symfony\Component\HttpFoundation\Response;

final readonly class PointsCardManager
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
    public function createAction(Points $points, ApiPointsCardCreateRequest $apiRequest): ApiPointsCardResponse
    {
        $message = PointsCardCreateMessage::create($points, $apiRequest->title);

        $pointsCard = $this->processor->dispatch($message);

        $apiPointsCard = $this->mapper->map($pointsCard, ApiPointsCard::class);

        return new ApiPointsCardResponse($apiPointsCard, Response::HTTP_CREATED);
    }

    /**
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function updateAction(PointsCard $pointsCard, ApiPointsCardUpdateRequest $apiRequest): ApiPointsCardResponse
    {
        $message = PointsCardUpdateMessage::create($pointsCard, $apiRequest->title);

        $pointsCard = $this->processor->dispatch($message);

        $apiPointsCard = $this->mapper->map($pointsCard, ApiPointsCard::class);

        return new ApiPointsCardResponse($apiPointsCard);
    }

    public function listAction(Points $points): ApiPointsCardListResponse
    {
        $apiPointsCards = $this->mapper->mapMultiple($points->getPointsCards(), ApiPointsCard::class);

        return new ApiPointsCardListResponse($apiPointsCards);
    }

    /**
     * @throws UnregisteredMappingException
     */
    public function infoAction(PointsCard $pointsCard): ApiPointsCardResponse
    {
        $apiPointsCard = $this->mapper->map($pointsCard, ApiPointsCard::class);

        return new ApiPointsCardResponse($apiPointsCard);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function deleteAction(PointsCard $pointsCard): ApiPointsCardDeleteResponse
    {
        $message = PointsCardDeleteMessage::create($pointsCard);

        $this->processor->dispatch($message);

        return new ApiPointsCardDeleteResponse();
    }
}
