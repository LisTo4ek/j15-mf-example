<?php

declare(strict_types=1);

namespace App\Webhook\Controller;

use App\Api\Resolver\PsrRequestArgumentResolver;
use App\Domain\ProviderWebhook\Message\ProviderWebhookMessage;
use App\Entity\Enum\Provider;
use App\Service\Log\ExceptionLogger;
use App\Webhook\Route\WebhookRoute;
use FOS\RestBundle\Controller\Annotations\Route;
use GuzzleHttp\Psr7\BufferStream;
use OpenApi\Attributes as OA;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapUploadedFile;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsController]
final class ProviderWebhookController
{
    private const string TAG = 'Webhook';

    public function __construct(
        private readonly MessageBusInterface $bus,
        private readonly ExceptionLogger $logger
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Route(
        path: '/webhook/{provider}/event',
        name: WebhookRoute::PROVIDER_EVENT,
        methods: [Request::METHOD_GET, Request::METHOD_POST],
    )]
    #[OA\Get(
        path: '/webhook/{provider}/event',
        summary: 'Provider webhook event',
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
                response: Response::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Server internal error'
            ),
        ]
    )]
    #[OA\Post(
        path: '/webhook/{provider}/event',
        summary: 'Provider webhook event',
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
                response: Response::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Server internal error'
            ),
        ]
    )]
    public function eventAction(
        string $provider,
        #[MapUploadedFile(resolver: PsrRequestArgumentResolver::class)]
        RequestInterface $psrRequest
    ): Response {
        try {
            $stream = new BufferStream(PHP_INT_MAX);
            $stream->write($psrRequest->getBody()->getContents());
            $psrRequest = $psrRequest->withBody($stream);
            $this->bus->dispatch(
                ProviderWebhookMessage::create(
                    Provider::from($provider),
                    $psrRequest
                )
            );
        } catch (\Throwable $e) {
            $this->logger->error($e);
        }

        return new Response();
    }
}
