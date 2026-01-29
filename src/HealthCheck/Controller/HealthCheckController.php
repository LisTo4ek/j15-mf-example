<?php

declare(strict_types=1);

namespace App\HealthCheck\Controller;

use App\HealthCheck\Dto\CheckDto;
use App\HealthCheck\HealthCheckService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Annotation\Route;

#[AsController]
final readonly class HealthCheckController
{
    public function __construct(
        private ?int $skipHealthCheck,
    ) {
    }

    #[Route(path: '/health-check', name: 'health_check', methods: ['GET'])]
    #[OA\Get(
        path: '/health-check',
        description: 'Health check',
        summary: 'Health check',
        tags: ['Health check'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        ref: new Model(type: CheckDto::class)
                    )
                )
            ),
            new OA\Response(
                response: 503,
                description: 'Service unavailable',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        ref: new Model(type: CheckDto::class)
                    )
                )
            ),
        ]
    )]
    public function healthCheckAction(
        HealthCheckService $service,
    ): JsonResponse {
        $responseDto = $service->check();

        return new JsonResponse(
            $responseDto->getData(),
            $responseDto->isOk()
                ? Response::HTTP_OK
                : ($this->skipHealthCheck() ? Response::HTTP_OK : Response::HTTP_SERVICE_UNAVAILABLE)
        );
    }

    private function skipHealthCheck(): bool
    {
        return (bool) ($this->skipHealthCheck ?? false);
    }
}
