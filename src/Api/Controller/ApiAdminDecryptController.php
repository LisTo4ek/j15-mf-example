<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\DecryptManager;
use App\Api\OpenApi\Response as OAResponse;
use App\Api\OpenApi\Response\OARequirements;
use App\Api\Response\ApiAdminDecryptResponse;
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
final class ApiAdminDecryptController
{
    private const string TAG = 'Decrypt';

    public function __construct(
        protected readonly DecryptManager $manager,
    ) {
    }

    /**
     * @throws \Exception
     */
    #[Rest\Get(
        path: '/api/admin/decrypt/{hash}',
        name: 'api_admin_decrypt_hash',
        requirements: ['hash' => OARequirements::HASH_MASK],
    )]
    #[Rest\View]
    #[OA\Get(
        path: '/api/admin/decrypt/{hash}',
        summary: 'Decrypt hash.',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_DECRYPT]]],
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'hash',
                description: 'Encrypted hash.',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: new Model(type: ApiAdminDecryptResponse::class)
                )
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OAServerErrorResponse(),
        ],
        deprecated: true
    )]
    #[IsGranted(Role::ROLE_ADMIN_DECRYPT)]
    public function decrypt(
        string $hash,
    ): ApiResponse {
        return $this->manager->decrypt($hash);
    }
}
