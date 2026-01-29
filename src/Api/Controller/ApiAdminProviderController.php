<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\ProviderManager;
use App\Api\OpenApi\Response\OAForbiddenErrorResponse;
use App\Api\OpenApi\Response\OAUnauthorizedErrorResponse;
use App\Api\Response\ApiAdminProviderListResponse;
use App\Api\Response\ApiResponse;
use App\Security\Entity\Role;
use App\Security\Entity\Scope;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AsController]
final readonly class ApiAdminProviderController
{
    private const string TAG = 'Providers';

    public function __construct(
        private ProviderManager $providerManager,
    ) {
    }

    #[Rest\Get(
        path: '/api/admin/providers',
        name: 'api_admin_providers_list',
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/providers',
        summary: 'Get providers list',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_PROVIDER_LIST]]],
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminProviderListResponse::class)
                )
            ),
            new OAUnauthorizedErrorResponse(),
            new OAForbiddenErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_ADMIN_PROVIDER_LIST)]
    public function list(): ApiResponse
    {
        return $this->providerManager->getList();
    }
}
