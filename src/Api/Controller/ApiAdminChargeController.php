<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\ChargeManager;
use App\Api\OpenApi\Parameter as OAParameter;
use App\Api\OpenApi\Parameter\Charge\OACheckoutChargeIdParameter;
use App\Api\OpenApi\Response\OABadRequestErrorResponse;
use App\Api\OpenApi\Response\OAForbiddenErrorResponse;
use App\Api\OpenApi\Response\OANotFoundErrorResponse;
use App\Api\OpenApi\Response\OARequirements;
use App\Api\OpenApi\Response\OAUnauthorizedErrorResponse;
use App\Api\Request\ApiAdminCheckoutChargeListRequest;
use App\Api\Request\ApiAdminCheckoutChargeTotalsRequest;
use App\Api\Request\ApiChargeCaptureRequest;
use App\Api\Request\ApiChargeChargeRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapQueryString;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Response\ApiAdminCheckoutChargeListResponse;
use App\Api\Response\ApiAdminCheckoutChargeTotalsResponse;
use App\Api\Response\ApiResponse;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutCharge;
use App\Domain\Charge\Enum\ChargeListSortByEnum;
use App\Entity\CheckoutCharge;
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
final readonly class ApiAdminChargeController
{
    private const string TAG = 'Admin Charge';

    public function __construct(
        private ChargeManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(path: '/api/admin/charges', name: 'api_admin_charges_list')]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/charges',
        summary: 'Get charges list',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHARGE_LIST]]],
        tags: [self::TAG],
        parameters: [
            new OAParameter\Charge\OACheckoutChargeIdParameter(),
            new OAParameter\Charge\OACheckoutIdParameter(),
            new OAParameter\Charge\OAMerchantIdParameter(),
            new OAParameter\Charge\OATripIdParameter(),
            new OAParameter\Charge\OAChargeStatusesParameter(),
            new OAParameter\OACreatedFromParameter(description: 'With Charges "created at" from datetime'),
            new OAParameter\OACreatedToParameter(description: 'With Charges "created at" to datetime'),
            new OAParameter\OAProvidersParameter(),
            new OAParameter\Charge\OAProviderRefdParameter(),
            new OAParameter\Charge\OAAmountFromParameter(),
            new OAParameter\Charge\OAAmountToParameter(),
            new OAParameter\Charge\OACurrenciesParameter(currencies: [
                Currency::USD->value,
                Currency::EUR->value,
                Currency::GBP->value,
            ],),
            new OAParameter\OAPaymentOptionParameter(),
            new OAParameter\Paginator\OAOffsetRequestParameter(),
            new OAParameter\Paginator\OALimitRequestParameter(),
            new OAParameter\Paginator\OASortByRequestParameter(
                new OA\Schema(
                    type: 'string',
                    default: ChargeListSortByEnum::CREATED_AT->value,
                    enum: ChargeListSortByEnum::class
                ),
            ),
            new OAParameter\Paginator\OASortDirRequestParameter(),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiAdminCheckoutChargeListResponse::class))
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHARGE_LIST)]
    public function list(
        #[MapQueryString(resolver: ArgumentResolver::class)]
        ApiAdminCheckoutChargeListRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->listAction($apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(path: '/api/admin/totals/charges', name: 'api_admin_charges_totals')]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/totals/charges',
        summary: 'Get charges totals',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHARGE_LIST]]],
        tags: ['Totals'],
        parameters: [
            new OAParameter\Charge\OACheckoutChargeIdParameter(),
            new OAParameter\Charge\OACheckoutIdParameter(),
            new OAParameter\Charge\OAMerchantIdParameter(),
            new OAParameter\Charge\OATripIdParameter(),
            new OAParameter\Charge\OAChargeStatusesParameter(),
            new OAParameter\OACreatedFromParameter(description: 'With Charges "created at" from datetime'),
            new OAParameter\OACreatedToParameter(description: 'With Charges "created at" to datetime'),
            new OAParameter\OAProvidersParameter(),
            new OAParameter\Charge\OAProviderRefdParameter(),
            new OAParameter\Charge\OAAmountFromParameter(),
            new OAParameter\Charge\OAAmountToParameter(),
            new OAParameter\Charge\OACurrenciesParameter(currencies: [
                Currency::USD->value,
                Currency::EUR->value,
                Currency::GBP->value,
            ],),
            new OAParameter\OAPaymentOptionParameter(),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiAdminCheckoutChargeTotalsResponse::class))
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHARGE_LIST)]
    public function totals(
        #[MapQueryString(resolver: ArgumentResolver::class)]
        ApiAdminCheckoutChargeTotalsRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->totalsAction($apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Get(
        path: '/api/admin/charges/{id}',
        name: 'api_admin_charges_info',
        requirements: ['id' => OARequirements::DIGIT_MASK],
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/charges/{id}',
        summary: 'Check status and get Charge info',
        security: [['oAuthSample' => [Scope::SCOPE_CHARGE_INFO]]],
        tags: [self::TAG],
        parameters: [new OACheckoutChargeIdParameter()],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminCheckoutCharge::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OANotFoundErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_CHARGE_INFO)]
    public function info(
        #[MapEntity]
        CheckoutCharge $charge,
    ): ApiResponse {
        return $this->manager->infoAction($charge);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/charges/{id}/authorize',
        name: 'api_admin_charges_authorize',
        requirements: ['id' => OARequirements::DIGIT_MASK]
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/charges/{id}/authorize',
        summary: 'Authorize Charge',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHARGE_AUTHORIZE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiChargeChargeRequest::class, groups: ['Default', 'admin'])
            )
        ),
        tags: [self::TAG],
        parameters: [new OACheckoutChargeIdParameter()],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminCheckoutCharge::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OABadRequestErrorResponse(),
            new OANotFoundErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHARGE_AUTHORIZE)]
    public function authorize(
        #[MapEntity]
        CheckoutCharge $charge,
        #[MapRequestPayload(serializationContext: [
            'groups' => [
                'Default',
                'admin',
            ],
        ], resolver: ArgumentResolver::class)]
        ApiChargeChargeRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->authorizeAction($charge, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/charges/{id}/capture',
        name: 'api_admin_charges_capture',
        requirements: ['id' => OARequirements::DIGIT_MASK]
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/charges/{id}/capture',
        summary: 'Capture Charge',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHARGE_CAPTURE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiChargeCaptureRequest::class)
            )
        ),
        tags: [self::TAG],
        parameters: [new OACheckoutChargeIdParameter()],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminCheckoutCharge::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OABadRequestErrorResponse(),
            new OANotFoundErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHARGE_CAPTURE)]
    public function capture(
        #[MapEntity]
        CheckoutCharge $charge,
        #[MapRequestPayload(serializationContext: ['groups' => ['Default']], resolver: ArgumentResolver::class)]
        ApiChargeCaptureRequest $apiRequest,
    ): ApiResponse {
        return $this->manager->captureAction($charge, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/charges/{id}/void',
        name: 'api_admin_charges_void',
        requirements: ['id' => OARequirements::DIGIT_MASK]
    )]
    #[Rest\View]
    #[OA\Post(
        path: '/api/admin/charges/{id}/void',
        summary: 'Void Charge',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_CHARGE_VOID]]],
        tags: [self::TAG],
        parameters: [new OACheckoutChargeIdParameter()],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminCheckoutCharge::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
            new OABadRequestErrorResponse(),
            new OANotFoundErrorResponse(),
        ]
    )]
    #[IsGranted(Role::ROLE_ADMIN_CHARGE_VOID)]
    public function void(
        #[MapEntity]
        CheckoutCharge $charge,
    ): ApiResponse {
        return $this->manager->voidAction($charge);
    }
}
