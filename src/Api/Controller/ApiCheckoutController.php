<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\CheckoutManager;
use App\Api\OpenApi\Response\OABadRequestErrorResponse;
use App\Api\OpenApi\Response\OAForbiddenErrorResponse;
use App\Api\OpenApi\Response\OANotFoundErrorResponse;
use App\Api\OpenApi\Response\OARequirements;
use App\Api\OpenApi\Response\OAServerErrorResponse;
use App\Api\OpenApi\Response\OAUnauthorizedErrorResponse;
use App\Api\OpenApi\Response\OAUnprocessableEntityErrorResponse;
use App\Api\OpenApi\Response\OAValidationRequestErrorResponse;
use App\Api\Request\ApiCheckoutChargeRequest;
use App\Api\Request\ApiCheckoutCreateRequest;
use App\Api\Request\ApiCheckoutUpdateRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\IdempotencyArgumentResolver;
use App\Api\Response\ApiCheckoutResponse;
use App\Api\Response\ApiResponse;
use App\Api\Response\Resource\ApiCheckout;
use App\Entity\Checkout;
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
final readonly class ApiCheckoutController
{
    private const string TAG = 'Checkout';

    public function __construct(
        private CheckoutManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(
        path: '/api/checkouts/{id}',
        name: 'api_checkouts_info',
        requirements: ['id' => OARequirements::UUID_MASK],
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/checkouts/{id}',
        summary: 'Get Checkout info',
        security: [['oAuthSample' => [Scope::SCOPE_CHECKOUT_INFO]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Checkout id (UUID)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiCheckout::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
            new OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_CHECKOUT_INFO)]
    public function info(
        #[MapEntity]
        Checkout $checkout,
    ): ApiResponse {
        return $this->manager->infoAction($checkout);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/checkouts',
        name: 'api_checkouts_create',
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/checkouts',
        summary: 'Create Checkout',
        security: [['oAuthSample' => [Scope::SCOPE_CHECKOUT_CREATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiCheckoutCreateRequest::class)
            )
        ),
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiCheckoutResponse::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OAValidationRequestErrorResponse(),
            new OAServerErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_CHECKOUT_CREATE)]
    public function create(
        #[MapEntity(resolver: IdempotencyArgumentResolver::class)]
        ?Checkout $checkout,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiCheckoutCreateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->createAction($checkout, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Patch(
        path: '/api/checkouts/{id}',
        name: 'api_checkouts_update',
        requirements: ['id' => OARequirements::UUID_MASK],
    )]
    #[Rest\View]
    #[OA\Patch(
        path: '/api/checkouts/{id}',
        summary: 'Update Checkout',
        security: [['oAuthSample' => [Scope::SCOPE_CHECKOUT_UPDATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiCheckoutUpdateRequest::class)
            )
        ),
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Checkout id (UUID)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiCheckout::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
            new OAValidationRequestErrorResponse(),
            new OABadRequestErrorResponse(),
            new OAServerErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_CHECKOUT_UPDATE)]
    public function update(
        #[MapEntity]
        Checkout $checkout,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiCheckoutUpdateRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->updateAction($checkout, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Delete(
        path: '/api/checkouts/{id}',
        name: 'api_checkouts_delete',
        requirements: ['id' => OARequirements::UUID_MASK],
    )]
    #[Rest\View]
    #[OA\Delete(
        path: '/api/checkouts/{id}',
        summary: 'Delete Checkout',
        security: [['oAuthSample' => [Scope::SCOPE_CHECKOUT_DELETE]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Checkout id (UUID)',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_NO_CONTENT,
                description: 'Success',
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
            new OAUnprocessableEntityErrorResponse(),
            new OAServerErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_CHECKOUT_DELETE)]
    public function delete(
        #[MapEntity]
        Checkout $checkout,
    ): ApiResponse {
        return $this->manager->deleteAction($checkout);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/checkouts/{id}/charge',
        name: 'api_checkouts_charge',
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/checkouts/{id}/charge',
        summary: 'Charge Checkout',
        security: [['oAuthSample' => [Scope::SCOPE_CHECKOUT_CHARGE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [new OA\Property(property: 'return_url', type: 'string')]
            )
        ),
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Checkout id (UUID)',
                in: 'path',
                required: true,
            ),
            new OA\Parameter(
                name: 'auto',
                description: 'If parameter is 1 will auto charge all checkout charges',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 0)
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiCheckout::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OAUnprocessableEntityErrorResponse(),
            new OAServerErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_CHECKOUT_CHARGE)]
    public function charge(
        #[MapEntity]
        Checkout $checkout,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiCheckoutChargeRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->chargeAction($checkout, $apiRequest);
    }
}
