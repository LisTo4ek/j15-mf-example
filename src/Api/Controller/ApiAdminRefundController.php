<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\RefundManager;
use App\Api\OpenApi\Parameter\OACustomerIdParameter;
use App\Api\OpenApi\Parameter\OADateFromParameter;
use App\Api\OpenApi\Parameter\OADateToParameter;
use App\Api\OpenApi\Parameter\OAExternalIdParameter;
use App\Api\OpenApi\Parameter\OAIdsParameter;
use App\Api\OpenApi\Parameter\OARefundIdParameter;
use App\Api\OpenApi\Parameter\OAStatusesParameter;
use App\Api\OpenApi\Parameter\Paginator\OALimitRequestParameter;
use App\Api\OpenApi\Parameter\Paginator\OAOffsetRequestParameter;
use App\Api\OpenApi\Parameter\Paginator\OASortByRequestParameter;
use App\Api\OpenApi\Parameter\Paginator\OASortDirRequestParameter;
use App\Api\OpenApi\Response\OAForbiddenErrorResponse;
use App\Api\OpenApi\Response\OANotFoundErrorResponse;
use App\Api\OpenApi\Response\OARequirements;
use App\Api\OpenApi\Response\OAServerErrorResponse;
use App\Api\OpenApi\Response\OAUnauthorizedErrorResponse;
use App\Api\OpenApi\Response\OAUnprocessableEntityErrorResponse;
use App\Api\OpenApi\Response\OAValidationRequestErrorResponse;
use App\Api\Request\ApiAdminRefundCreateRequest;
use App\Api\Request\ApiAdminRefundListRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapQueryString;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\IdempotencyArgumentResolver;
use App\Api\Response\ApiAdminRefundListResponse;
use App\Api\Response\ApiAdminRefundResponse;
use App\Api\Response\ApiResponse;
use App\Entity\Refund;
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
final readonly class ApiAdminRefundController
{
    private const string TAG = 'Refunds';

    public function __construct(
        private RefundManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/refunds',
        name: 'api_refund_create',
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/refunds',
        summary: 'Create Refund',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_REFUND_CREATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiAdminRefundCreateRequest::class)
            )
        ),
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminRefundResponse::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OAValidationRequestErrorResponse(),
            new OAServerErrorResponse(),
        ],
        deprecated: true
    )]
    #[IsGranted(Role::ROLE_ADMIN_REFUND_CREATE)]
    public function create(
        #[MapEntity(resolver: IdempotencyArgumentResolver::class)]
        ?Refund $refund,
        #[MapRequestPayload(serializationContext: ['groups' => ['Default']], resolver: ArgumentResolver::class)]
        ApiAdminRefundCreateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->createAction($refund, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(
        path: '/api/admin/refunds/{id}',
        name: 'api_admin_refund_info',
        requirements: ['id' => OARequirements::UUID_MASK]
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/refunds/{id}',
        summary: 'Refund info',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_REFUND_INFO]]],
        tags: [self::TAG],
        parameters: [new OARefundIdParameter()],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminRefundResponse::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
        ],
        deprecated: true
    )]
    #[IsGranted(Role::ROLE_ADMIN_REFUND_INFO)]
    public function info(
        #[MapEntity]
        Refund $refund,
    ): ApiResponse {
        return $this->manager->infoAction($refund);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(path: '/api/admin/refunds', name: 'api_admin_refunds_list')]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/refunds',
        summary: 'Get Refunds list by filter',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_REFUND_LIST]]],
        tags: [self::TAG],
        parameters: [
            new OAIdsParameter(description: 'With Refunds ids (UUID)'),
            new OAStatusesParameter(
                description: 'With Refund statuses',
                statuses: ['CREATED', 'CANCELED', 'PENDING', 'OK', 'FAILED'],
            ),
            new OADateFromParameter(description: 'With Refunds created at from'),
            new OADateToParameter(description: 'With Refunds created at to'),
            new OACustomerIdParameter(),
            new OAExternalIdParameter(),
            new OAOffsetRequestParameter(),
            new OALimitRequestParameter(),
            new OASortByRequestParameter(),
            new OASortDirRequestParameter(),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiAdminRefundListResponse::class))
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
        ],
        deprecated: true
    )]
    #[IsGranted(Role::ROLE_ADMIN_REFUND_LIST)]
    public function list(
        #[MapQueryString(resolver: ArgumentResolver::class)]
        ApiAdminRefundListRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->listAction($apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/refunds/{id}/apply',
        name: 'api_admin_refund_apply',
        requirements: ['id' => OARequirements::UUID_MASK]
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/refunds/{id}/apply',
        summary: 'Apply Refund',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_REFUND_APPLY]]],
        tags: [self::TAG],
        parameters: [new OARefundIdParameter()],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminRefundResponse::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
            new OAUnprocessableEntityErrorResponse(),
        ],
        deprecated: true
    )]
    #[IsGranted(Role::ROLE_ADMIN_REFUND_APPLY)]
    public function apply(
        #[MapEntity]
        Refund $refund,
    ): ApiResponse {
        return $this->manager->applyAction($refund);
    }
}
