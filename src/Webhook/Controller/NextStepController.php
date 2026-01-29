<?php

declare(strict_types=1);

namespace App\Webhook\Controller;

use App\Domain\Common\Dto\ResultStatus;
use App\Domain\NextStep\Dto\NextStepResultDto;
use App\Domain\NextStep\Message\RequestNextStepMessage;
use App\Service\Link\UrlGeneratorHelper;
use App\Webhook\Route\WebhookRoute;
use FOS\RestBundle\Controller\Annotations\Get;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

#[AsController]
final class NextStepController
{
    private const string TAG = 'Payment';

    public function __construct(
        private readonly MessageBusInterface $bus
    ) {
    }

    #[Get(
        path: '/next-step/{contentId}',
        name: WebhookRoute::NEXT_STEP,
        methods: Request::METHOD_GET,
    )]
    #[OA\Get(
        path: '/next-step/{contentId}',
        summary: 'Payment confirm next step action',
        tags: [self::TAG],
        parameters: [
            new OA\Parameter(
                name: 'contentId',
                description: 'Content identifier',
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
    public function nextStepAction(string $contentId): Response
    {
        $envelope = $this->bus->dispatch(RequestNextStepMessage::create($contentId));

        /** @var HandledStamp $stamp */
        $stamp = $envelope->last(HandledStamp::class);

        /** @var NextStepResultDto $nextStepDto */
        $nextStepDto = $stamp->getResult();

        if ($nextStepDto->resultStatus !== ResultStatus::OK) {
            throw new NotFoundHttpException();
        }

        if ($nextStepDto->method === Request::METHOD_GET && $nextStepDto->redirectUrl) {
            $redirectUrl = $nextStepDto->redirectUrl;

            if ($nextStepDto->status) {
                $redirectUrl = UrlGeneratorHelper::addParameters($redirectUrl, ['status' => $nextStepDto->status]);
            }

            return new RedirectResponse($redirectUrl);
        }

        return new Response($nextStepDto->content ?? '');
    }
}
