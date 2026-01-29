<?php

declare(strict_types=1);

namespace App\Webhook\Controller;

use App\Api\OpenApi\Response\OARequirements;
use App\Api\Resolver\ArgumentResolver;
use App\Api\Resolver\Attribute\MapRequestPayload;
use App\Api\Resolver\PaymentVerificationContentArgumentResolver;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Message\AuthoriseVerificationMessage;
use App\Domain\CheckoutPaymentVerification\Message\ConfirmVerificationMessage;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Helper\Money;
use App\Webhook\Request\ConfirmVerificationRequest;
use App\Webhook\Route\WebhookRoute;
use AutoMapperPlus\AutoMapperInterface;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

#[AsController]
final readonly class PublicPaymentVerificationController
{
    private const string TAG = 'Public';

    public function __construct(
        private AutoMapperInterface $mapper,
        private MessageBusInterface $bus,
    ) {
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Route(
        path: '/public/verify/{contentId}',
        name: WebhookRoute::PAYMENT_VERIFY_PAGE,
        requirements: ['contentId' => OARequirements::UUID_MASK],
        methods: [Request::METHOD_GET]
    )]
    #[OA\Get(
        path: '/public/verify/{contentId}',
        summary: 'Client verification page',
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'contentId',
                description: 'content identity',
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
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Resource is not found'
            ),
        ]
    )]
    public function init(
        #[MapQueryParameter(
            options: ['parameter' => 'contentId'],
            resolver: PaymentVerificationContentArgumentResolver::class,
        )]
        PaymentVerificationContentDto $dto,
    ): Response {
        $statusCode = Response::HTTP_OK;

        return new Response((string) $dto->paymentId, $statusCode);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Route(
        path: '/public/verify/{contentId}/authorise',
        name: WebhookRoute::PAYMENT_VERIFY_AUTHORISE,
        requirements: ['contentId' => OARequirements::UUID_MASK],
        methods: [Request::METHOD_POST]
    )]
    #[OA\Post(
        path: '/public/verify/{contentId}/authorise',
        summary: 'Client verification authorise',
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'contentId',
                description: 'content identity',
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
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Resource is not found'
            ),
        ]
    )]
    public function authorise(
        #[MapQueryParameter(
            options: ['parameter' => 'contentId'],
            resolver: PaymentVerificationContentArgumentResolver::class,
        )]
        PaymentVerificationContentDto $dto,
    ): Response {
        $message = $this->mapper->map($dto, AuthoriseVerificationMessage::class);

        $envelope = $this->bus->dispatch($message);

        /** @var HandledStamp|null $stamp */
        $stamp = $envelope->last(HandledStamp::class);
        /** @var HandlerResultDto|null $result */
        $result = $stamp?->getResult();
        if (!$result?->isOk()) {
            return new Response(null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return new Response(null, Response::HTTP_OK);
    }

    /**
     * @throws \Throwable
     */
    #[Rest\Route(
        path: '/public/verify/{contentId}/confirm',
        name: WebhookRoute::PAYMENT_VERIFY_CONFIRM,
        requirements: ['contentId' => OARequirements::UUID_MASK],
        methods: [Request::METHOD_POST]
    )]
    #[OA\Post(
        path: '/public/verify/{contentId}/confirm',
        summary: 'Client verification confirm amount',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ConfirmVerificationRequest::class)
            )
        ),
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'contentId',
                description: 'content identity',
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
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Resource is not found'
            ),
        ]
    )]
    public function confirm(
        #[MapQueryParameter(
            options: ['parameter' => 'contentId'],
            resolver: PaymentVerificationContentArgumentResolver::class,
        )]
        PaymentVerificationContentDto $dto,
        #[MapRequestPayload(
            resolver: ArgumentResolver::class,
            validationFailedStatusCode: Response::HTTP_BAD_REQUEST,
        )]
        ConfirmVerificationRequest $request,
    ): Response {
        /** @var ConfirmVerificationMessage $message */
        $message = $this->mapper->map($dto, ConfirmVerificationMessage::class);
        $message->amount = Money::toFloat($request->amount);

        $envelope = $this->bus->dispatch($message);

        /** @var HandledStamp|null $stamp */
        $stamp = $envelope->last(HandledStamp::class);
        /** @var HandlerResultDto|null $result */
        $result = $stamp?->getResult();
        if (!$result?->isOk()) {
            return new Response(null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return new Response(null, Response::HTTP_OK);
    }
}
