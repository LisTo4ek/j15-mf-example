<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\PointsManager;
use App\Api\OpenApi\Parameter\Paginator\OALimitRequestParameter;
use App\Api\OpenApi\Parameter\Paginator\OAOffsetRequestParameter;
use App\Api\OpenApi\Parameter\Paginator\OASortByRequestParameter;
use App\Api\OpenApi\Parameter\Paginator\OASortDirRequestParameter;
use App\Api\OpenApi\Response as OAResponse;
use App\Api\Request\ApiPointsCreateRequest;
use App\Api\Request\ApiPointsListRequest;
use App\Api\Request\ApiPointsUpdateRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapQueryString;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\RepositoryMap;
use App\Api\Response\ApiPointsListResponse;
use App\Api\Response\ApiResponse;
use App\Api\Response\Resource\ApiPoints;
use App\Entity\Points;
use App\Security\Entity\Role;
use App\Security\Entity\Scope;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AsController]
final class ApiPointsController
{
    private const string TAG = 'Points';

    public function __construct(
        private readonly PointsManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(
        path: '/api/points/{type}',
        name: 'api_points_info',
        requirements: ['type' => OAResponse\OARequirements::POINTS],
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/points/{type}',
        summary: 'Get Points info',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_INFO]]],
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
                content: new OA\JsonContent(
                    ref: new Model(type: ApiPoints::class)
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
        #[MapEntity(expr: RepositoryMap::POINTS_FIND_EXPR, message: RepositoryMap::POINTS_FIND_MSG)]
        Points $points,
    ): ApiResponse {
        return $this->manager->infoAction($points);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(path: '/api/points', name: 'api_points_list')]
    #[Rest\View]
    #[OA\Get(
        path: '/api/points',
        summary: 'Get Points list',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_LIST]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'active',
                description: 'Is active? Default: 1',
                in: 'query',
                required: false,
            ),
            new OAOffsetRequestParameter(),
            new OALimitRequestParameter(),
            new OASortByRequestParameter(schema: new OA\Schema(type: 'string', default: 'type')),
            new OASortDirRequestParameter(
                schema: new OA\Schema(description: '0 - ASC, 1 - DESC', type: 'integer', default: 0, enum: [0, 1])
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiPointsListResponse::class))
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_LIST)]
    public function list(
        #[MapQueryString(resolver: ArgumentResolver::class)]
        ApiPointsListRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->listAction($apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/points',
        name: 'api_points_create',
    )]
    #[Rest\View(statusCode: Response::HTTP_CREATED)]
    #[OA\Post(
        path: '/api/points',
        summary: 'Create Points',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_CREATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiPointsCreateRequest::class)
            )
        ),
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiPoints::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OAUnprocessableEntityErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_POINTS_CREATE)]
    public function create(
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiPointsCreateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->createAction($apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Patch(
        path: '/api/points/{type}',
        name: 'api_points_update',
        requirements: ['type' => OAResponse\OARequirements::POINTS],
    )]
    #[Rest\View]
    #[OA\Patch(
        path: '/api/points/{type}',
        summary: 'Update Points',
        security: [['oAuthSample' => [Scope::SCOPE_POINTS_UPDATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiPointsUpdateRequest::class)
            )
        ),
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiPoints::class)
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
        #[MapEntity(expr: RepositoryMap::POINTS_FIND_EXPR, message: RepositoryMap::POINTS_FIND_MSG)]
        Points $points,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiPointsUpdateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->updateAction($points, $apiRequest);
    }
}
