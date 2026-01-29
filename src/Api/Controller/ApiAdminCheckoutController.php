<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\CheckoutManager;
use App\Api\OpenApi\Parameter as OAParameter;
use App\Api\OpenApi\Response as OAResponse;
use App\Api\Request\ApiAdminCheckoutListRequest;
use App\Api\Request\ApiAdminCheckoutVerifyRequest;
use App\Api\Request\ApiCheckoutCreateRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapQueryString;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\IdempotencyArgumentResolver;
use App\Api\Response as ApiResponse;
use App\Api\Response\Resource\Admin\ApiAdminCheckout;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutVerify;
use App\Entity\Checkout;
use App\Entity\Enum\Currency;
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
final readonly class ApiAdminCheckoutController
{
    private const string TAG = 'Admin Checkout';

    public function __construct(
        private CheckoutManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(
        path: '/api/admin/checkouts/{id}',
        name: 'api_admin_checkouts_info',
        requirements: ['id' => OAResponse\OARequirements::UUID_MASK],
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/checkouts/{id}',
        summary: 'Get Checkout info',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHECKOUT_INFO]]],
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
                    ref: new Model(type: ApiAdminCheckout::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHECKOUT_INFO)]
    public function info(
        #[MapEntity]
        Checkout $checkout,
    ): ApiResponse\ApiResponse {
        return $this->manager->infoAdminAction($checkout);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(path: '/api/admin/checkouts', name: 'api_admin_checkouts_list')]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/checkouts',
        summary: 'Get Checkouts list by filter',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHECKOUT_LIST]]],
        tags: [self::TAG],
        parameters: [
            new OAParameter\OAIdsParameter(description: 'With Checkouts ids (UUID)'),
            new OAParameter\OAStatusesParameter(description: 'With Checkouts statuses',),
            new OAParameter\OADateFromParameter(description: 'With Checkouts created at from', deprecated: true),
            new OAParameter\OADateToParameter(description: 'With Checkouts created at to', deprecated: true),
            new OAParameter\OACreatedFromParameter(description: 'With Checkouts created at from with time'),
            new OAParameter\OACreatedToParameter(description: 'With Checkouts created at to with time'),
            new OAParameter\OACustomerIdParameter(deprecated: true),
            new OAParameter\OAExternalIdParameter(deprecated: true),
            new OAParameter\OAReferenceIdParameter(),
            new OAParameter\OACustomerExternalIdParameter(),
            new OAParameter\OAProvidersParameter(),
            new OAParameter\OACurrencyParameter(currencies: [
                Currency::USD->value,
                Currency::EUR->value,
                Currency::GBP->value,
            ],),
            new OAParameter\OAPaymentOptionParameter(),
            new OAParameter\OAFlowTypeParameter(),
            new OAParameter\Paginator\OAOffsetRequestParameter(),
            new OAParameter\Paginator\OALimitRequestParameter(),
            new OAParameter\Paginator\OASortByRequestParameter(),
            new OAParameter\Paginator\OASortDirRequestParameter(),
            new OAParameter\OACheckoutSearchParameter(),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiResponse\ApiAdminCheckoutListResponse::class))
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHECKOUT_LIST)]
    public function list(
        #[MapQueryString(resolver: ArgumentResolver::class)]
        ApiAdminCheckoutListRequest $apiRequest,
    ): ApiResponse\ApiResponse {
        return $this->manager->listAction($apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/checkouts',
        name: 'api_admin_checkouts_create',
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/checkouts',
        summary: 'Create Checkout',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHECKOUT_CREATE]]],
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
                    ref: new Model(type: ApiResponse\ApiCheckoutResponse::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHECKOUT_CREATE)]
    public function create(
        #[MapEntity(resolver: IdempotencyArgumentResolver::class)]
        ?Checkout $checkout,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiCheckoutCreateRequest $apiRequest,
    ): ApiResponse\ApiResponse {
        return $this->manager->createAction($checkout, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/checkouts/{id}/verify',
        name: 'api_admin_checkouts_verify',
        requirements: ['id' => OAResponse\OARequirements::UUID_MASK],
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/checkouts/{id}/verify',
        summary: 'Verify checkout payments',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHECKOUT_VERIFY]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiAdminCheckoutVerifyRequest::class)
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
                    ref: new Model(type: ApiAdminCheckoutVerify::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OANotFoundErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OAUnprocessableEntityErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHECKOUT_VERIFY)]
    public function verify(
        #[MapEntity]
        Checkout $checkout,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiAdminCheckoutVerifyRequest $apiRequest,
    ): ApiResponse\ApiResponse {
        return $this->manager->verifyAction($checkout, $apiRequest);
    }
}
