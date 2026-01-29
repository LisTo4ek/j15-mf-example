<?php

declare(strict_types=1);

namespace App\PublicApi\Controller;

use App\Api\OpenApi\Response\OARequirements;
use App\Api\Resolver\PaymentVerificationContentArgumentResolver;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\PublicApi\Route\PublicApiRoute;
use App\Webhook\Route\WebhookRoute;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\RouterInterface;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

#[AsController]
final readonly class PublicApiVerificationPageController
{
    public function __construct(
        private Environment $twig,
        private RouterInterface $router,
    ) {
    }

    /**
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     */
    #[Route(
        path: '/public/verify/{contentId}',
        name: PublicApiRoute::PAYMENT_VERIFY_PAGE,
        requirements: ['contentId' => OARequirements::UUID_MASK],
        methods: [Request::METHOD_GET],
    )]
    public function index(
        #[MapQueryParameter(
            options: ['parameter' => 'contentId'],
            resolver: PaymentVerificationContentArgumentResolver::class,
        )]
        PaymentVerificationContentDto $dto,
    ): Response {
        return new Response(
            $this->twig->render('verification/index.html.twig', [
                'initUrl' => $this->router->generate(WebhookRoute::PAYMENT_VERIFY_AUTHORISE, ['contentId' => $dto->id]),
                'verifyUrl' => $this->router->generate(WebhookRoute::PAYMENT_VERIFY_CONFIRM, ['contentId' => $dto->id]),
            ])
        );
    }
}
