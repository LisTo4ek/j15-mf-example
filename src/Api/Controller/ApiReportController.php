<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Api\Manager\ReportManager;
use App\Api\OpenApi\Response as OAResponse;
use App\Api\Request\ApiAdminReportGenerateRequest;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\RepositoryMap;
use App\Api\Response as ApiResponse;
use App\Entity\Report;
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
final readonly class ApiReportController
{
    private const string TAG = 'Report';

    public function __construct(
        private ReportManager $manager,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/reports/{reportType}',
        name: 'api_admin_report_generate',
        requirements: ['reportType' => OAResponse\OARequirements::REPORTS],
    )]
    #[Rest\View(statusCode: Response::HTTP_CREATED)]
    #[OA\Post(
        path: '/api/admin/reports/{reportType}',
        summary: 'Generate report by parameters',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_REPORTS_GENERATE]]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ApiAdminReportGenerateRequest::class),
            )
        ),
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_CREATED,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiResponse\ApiAdminReportResponse::class))
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OABadRequestErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_ADMIN_REPORTS_GENERATE)]
    public function generate(
        string $reportType,
        #[MapRequestPayload(resolver: ArgumentResolver::class)]
        ApiAdminReportGenerateRequest $apiRequest,
    ): ApiResponse\ApiAdminReportResponse {
        return $this->manager->generateAction($reportType, $apiRequest);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Post(
        path: '/api/admin/reports/download/{reportCode}',
        name: 'api_admin_report_download',
        requirements: ['reportCode' => OAResponse\OARequirements::HASH_MASK],
    )
    ]
    #[Rest\View(statusCode: Response::HTTP_OK)]
    #[OA\Post(
        path: '/api/admin/reports/download/{reportCode}',
        summary: 'Download report',
        security: [['oAuthSample' => [Scope::SCOPE_ADMIN_REPORTS_DOWNLOAD]]],
        tags: [self::TAG],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success',
                content: new OA\JsonContent(ref: new Model(type: ApiResponse\ApiAdminReportResponse::class))
            ),
            new OAResponse\OAUnauthorizedErrorResponse(),
            new OAResponse\OAValidationRequestErrorResponse(),
            new OAResponse\OABadRequestErrorResponse(),
            new OAResponse\OAForbiddenErrorResponse(),
        ],
    )]
    #[IsGranted(Role::ROLE_ADMIN_REPORTS_DOWNLOAD)]
    public function download(
        #[MapEntity(expr: RepositoryMap::REPORT_FIND_EXPR, message: RepositoryMap::REPORT_FIND_MSG)]
        Report $report,
    ): ApiResponse\ApiAdminReportResponse {
        return $this->manager->downloadAction($report);
    }
}
