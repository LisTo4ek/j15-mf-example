<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Handler;

use App\Domain\Checkout\Message\AsyncCheckoutCancelMessage;
use App\Domain\Checkout\Message\CheckoutCancelMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Repository\Checkout\CheckoutRepository;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

final readonly class CheckoutCancelHandler
{
    public function __construct(
        private CheckoutRepository $repository,
        private CheckoutProcessor $checkoutProcessor,
        private CheckoutStatusService $statusService,
        private ExceptionLogger $logger,
    ) {
    }

    #[AsMessageHandler]
    public function handleSync(CheckoutCancelMessage $message): HandlerResultDto
    {
        return $this->process($message->checkout);
    }

    #[AsMessageHandler]
    public function handleAsync(AsyncCheckoutCancelMessage $message): void
    {
        $checkout = $this->repository->find($message->checkoutId);
        if (!$checkout) {
            return;
        }

        $this->process($checkout);
    }

    private function process(Checkout $checkout): HandlerResultDto
    {
        if (!$this->statusService->allowedToCancel($checkout)) {
            return HandlerResultDto::create(
                ResultStatus::VALIDATION_ERROR,
                $checkout,
            );
        }

        try {
            $this->statusService->cancel($checkout);
            $this->checkoutProcessor->update($checkout);

            return HandlerResultDto::ok($checkout);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }
}
