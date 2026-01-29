<?php

declare(strict_types=1);

namespace App\Webhook\Controller;

use App\Api\Resolver\PsrRequestArgumentResolver;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\ProviderWebhook\Dto\ProviderNotificationResultDto;
use App\Domain\ProviderWebhook\Message\ProviderNotificationMessage;
use App\Entity\Enum\Provider;
use App\Webhook\Route\WebhookRoute;
use FOS\RestBundle\Controller\Annotations\Route;
use OpenApi\Attributes as OA;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapUploadedFile;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

#[AsController]
final class ProviderNotificationUrlController
{
    private const string TAG = 'Notification';

    public function __construct(
        private readonly MessageBusInterface $bus,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Route(
        path: '/notification/{provider}',
        name: WebhookRoute::PROVIDER_NOTIFICATION,
        methods: [Request::METHOD_GET, Request::METHOD_POST],
    )]
    #[OA\Get(
        path: '/notification/{provider}',
        summary: 'Notification url for provider.',
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'provider',
                description: 'Provider',
                in: 'path',
                required: true,
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success'
            ),
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Not found'
            ),
            new OA\Response(
                response: Response::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Server internal error'
            ),
        ]
    )]
    public function notificationAction(
        string $provider,
        #[MapUploadedFile(resolver: PsrRequestArgumentResolver::class)]
        RequestInterface $psrRequest,
    ): Response {
        $envelope = $this->bus->dispatch(
            ProviderNotificationMessage::create(
                Provider::from($provider),
                $psrRequest
            )
        );

        /** @var HandledStamp $stamp */
        $stamp = $envelope->last(HandledStamp::class);

        /** @var ProviderNotificationResultDto|null $result */
        $result = $stamp->getResult();

        if ($result?->redirectUrl) {
            return new RedirectResponse($result->redirectUrl);
        }

        $statusCode = match ($result?->status) {
            ResultStatus::OK => Response::HTTP_OK,
            ResultStatus::VALIDATION_ERROR => Response::HTTP_BAD_REQUEST,
            ResultStatus::NOT_FOUND => Response::HTTP_NOT_FOUND,
            default => Response::HTTP_INTERNAL_SERVER_ERROR,
        };

        return new Response('', $statusCode);
    }
}
