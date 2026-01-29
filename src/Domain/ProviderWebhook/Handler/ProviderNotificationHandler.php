<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Handler;

use App\Domain\Charge\Service\FraudService;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\ProviderWebhook\Dto\ProviderNotificationResultDto;
use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Message\ProviderNotificationMessage;
use App\Domain\ProviderWebhook\Service\NotificationProcessor;
use App\Domain\ProviderWebhook\Service\ProviderNotificationServiceInterface;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Service\Link\NextStepLinkGeneratorService;
use App\Service\Link\UrlGeneratorHelper;
use App\Service\Log\ExceptionLogger;
use App\Service\NextStep\NextStepChargeService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ProviderNotificationHandler
{
    /** @param array<ProviderNotificationServiceInterface> $services */
    public function __construct(
        private iterable $services,
        private NextStepChargeService $nextStepChargeService,
        private NextStepLinkGeneratorService $nextStepLinkGenerator,
        private NotificationProcessor $notificationProcessor,
        private FraudService $fraudService,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(ProviderNotificationMessage $message): ProviderNotificationResultDto
    {
        $provider = $message->provider;
        $request = $message->request;

        $providerService = $this->getProviderService($provider);
        if (!$providerService) {
            return ProviderNotificationResultDto::create(ResultStatus::SYSTEM_ERROR);
        }

        $dto = $providerService->process($request);
        if (!$dto) {
            return ProviderNotificationResultDto::create(ResultStatus::VALIDATION_ERROR);
        }

        try {
            return $this->process($provider, $dto);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return ProviderNotificationResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }

    private function getProviderService(Provider $provider): ?ProviderNotificationServiceInterface
    {
        foreach ($this->services as $handler) {
            if ($handler->hasSupport($provider)) {
                return $handler;
            }
        }

        return null;
    }

    /**
     * @throws \RedisException
     */
    private function process(Provider $provider, ProviderWebhookDto $dto): ProviderNotificationResultDto
    {
        $charge = $this->notificationProcessor->process($provider, $dto, false);
        if (!$charge) {
            return ProviderNotificationResultDto::create(ResultStatus::NOT_FOUND);
        }

        $this->fraudService->validate($charge);

        return ProviderNotificationResultDto::create(
            ResultStatus::OK,
            $this->getNextStep($charge)
        );
    }

    /**
     * @throws \RedisException
     */
    private function getNextStep(CheckoutCharge $charge): ?string
    {
        $contentId = $this->nextStepChargeService->find($charge);

        if (!$contentId) {
            $redirectUrl = $charge->getCheckout()->getReturnUrl();

            return $redirectUrl
                ? UrlGeneratorHelper::addParameters(
                    $redirectUrl,
                    ['status' => $charge->getCheckout()->getStatus()->value]
                )
                : null;
        }

        return $this->nextStepLinkGenerator->generate($contentId);
    }
}
