<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\PointsCardManager;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\OpenApi\Response as OAResponse;
use App\Api\OpenApi\Response\OARequirements;
use App\Api\Request\ApiPointsCardCreateRequest;
use App\Api\Request\ApiPointsCardUpdateRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\RepositoryMap;
use App\Api\Response\ApiPointsCardListResponse;
use App\Api\Response\ApiResponse;
use App\Api\Response\Resource\ApiPointsCard;
use App\Entity\Points;
use App\Entity\PointsCard;
use App\Security\Entity\Role;
use App\Security\Entity\Scope;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AsController]
final readonly class ApiPointsCardController
{
    private const string TAG = 'Points cards';

    public function __construct(
        private PointsCardManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/points/{type}/cards',
        name: 'api_points_cards_create',
    )]
    #[Rest\View(statusCode: Response::HTTP_CREATED)]
    #[OA\Post(
        path: '/api/points/{type}/cards',
        summary: 'Create Points card',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_CREATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiPointsCardCreateRequest::class)
            )
        ),
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'type',
                description: 'Points type (string)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiPointsCard::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_CREATE)]
    public function create(
        #[MapEntity(expr: RepositoryMap::POINTS_FIND_EXPR, message: RepositoryMap::POINTS_FIND_MSG)]
        Points $points,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiPointsCardCreateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->createAction($points, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Patch(
        path: '/api/points/{type}/cards/{id}',
        name: 'api_points_cards_update',
        requirements: ['id' => OARequirements::DIGIT_MASK]
    )]
    #[Rest\View]
    #[OA\Patch(
        path: '/api/points/{type}/cards/{id}',
        summary: 'Update Points card',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_UPDATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiPointsCardUpdateRequest::class)
            )
        ),
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'type',
                description: 'Points type (string)',
                in: 'path',
                required: true,
            ),
            new OA\Parameter(
                name: 'id',
                description: 'Points card id (integer)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiPointsCard::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_UPDATE)]
    public function update(
        #[MapEntity(expr: RepositoryMap::POINTS_CARD_FIND_EXPR, message: RepositoryMap::POINTS_CARD_FIND_MSG)]
        PointsCard $pointsCard,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiPointsCardUpdateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->updateAction($pointsCard, $apiRequest);
    }

    #[Rest\Get(
        path: '/api/points/{type}/cards',
        name: 'api_points_cards_list',
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/points/{type}/cards',
        summary: 'Get Points card list',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_LIST]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'type',
                description: 'Points type (string)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiPointsCardListResponse::class))
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_LIST)]
    public function list(
        #[MapEntity(expr: RepositoryMap::POINTS_FIND_EXPR, message: RepositoryMap::POINTS_FIND_MSG)]
        Points $points,
    ): ApiResponse {
        return $this->manager->listAction($points);
    }

    /**
     * @throws UnregisteredMappingException
     */
    #[Rest\Get(
        path: '/api/points/{type}/cards/{id}',
        name: 'api_points_cards_info',
        requirements: ['id' => OARequirements::DIGIT_MASK]
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/points/{type}/cards/{id}',
        summary: 'Get points card info',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_INFO]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'type',
                description: 'Points type (string)',
                in: 'path',
                required: true,
            ),
            new OA\Parameter(
                name: 'id',
                description: 'Points card id (integer)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiPointsCard::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_INFO)]
    public function info(
        #[MapEntity(expr: RepositoryMap::POINTS_CARD_FIND_EXPR, message: RepositoryMap::POINTS_CARD_FIND_MSG)]
        PointsCard $pointsCard,
    ): ApiResponse {
        return $this->manager->infoAction($pointsCard);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    #[Rest\Delete(
        path: '/api/points/{type}/cards/{id}',
        name: 'api_points_cards_delete',
        requirements: ['id' => OARequirements::DIGIT_MASK]
    )]
    #[Rest\View(statusCode: Response::HTTP_NO_CONTENT)]
    #[OA\Delete(
        path: '/api/points/{type}/cards/{id}',
        summary: 'Delete points card',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_CREATE]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'type',
                description: 'Points type (string)',
                in: 'path',
                required: true,
            ),
            new OA\Parameter(
                name: 'id',
                description: 'Points card id (integer)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_NO_CONTENT,
                description: 'Success',
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_CREATE)]
    public function delete(
        #[MapEntity(expr: RepositoryMap::POINTS_CARD_FIND_EXPR, message: RepositoryMap::POINTS_CARD_FIND_MSG)]
        PointsCard $pointsCard,
    ): ApiResponse {
        return $this->manager->deleteAction($pointsCard);
    }
}
