<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Handler;

use App\Domain\Charge\Message\AsyncCheckTripStatusMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\TripStatus\CheckTripStatusService;
use App\Entity\Checkout;
use App\Repository\Checkout\CheckoutRepository;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CheckoutCheckTripStatusHandler
{
    public function __construct(
        private CheckoutRepository $checkoutRepository,
        private CheckTripStatusService $checkTripStatusService,
        private CheckoutProcessor $checkoutProcessor,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(AsyncCheckTripStatusMessage $message): void
    {
        $checkout = $this->getCheckout($message->checkoutId);
        if (!$checkout) {
            return;
        }

        try {
            $resultDto = $this->checkTripStatusService->checkTripStatus($checkout->getRefId());
            $this->checkoutProcessor->updateTripStatus($checkout, $resultDto->status);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return;
        }
    }

    public function getCheckout(string $checkoutId): ?Checkout
    {
        return $this->checkoutRepository->find($checkoutId);
    }
}
