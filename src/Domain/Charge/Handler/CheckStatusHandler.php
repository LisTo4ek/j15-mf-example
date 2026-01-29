<?php

declare(strict_types=1);

namespace App\Domain\Charge\Handler;

use App\Domain\Charge\Message\AsyncCheckStatusMessage;
use App\Domain\Charge\Message\CheckStatusMessage;
use App\Domain\Charge\Service\CheckStatus\CheckStatusService;
use App\Domain\Charge\Service\FraudService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Entity\CheckoutCharge;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

final readonly class CheckStatusHandler
{
    public function __construct(
        private CheckoutChargeRepository $repository,
        private CheckStatusService $service,
        private FraudService $fraudService,
        private ExceptionLogger $logger,
    ) {
    }

    #[AsMessageHandler]
    public function handleSync(CheckStatusMessage $message): HandlerResultDto
    {
        $this->process($message->charge, true);

        return HandlerResultDto::ok();
    }

    #[AsMessageHandler]
    public function handleAsync(AsyncCheckStatusMessage $message): void
    {
        $charge = $this->repository->find($message->chargeId);
        if (!$charge) {
            return;
        }

        $this->process($charge, $message->force);
    }

    private function process(CheckoutCharge $charge, bool $force): void
    {
        try {
            $this->service->checkStatus($charge, $force);
            $this->fraudService->validate($charge);
        } catch (\Throwable $e) {
            $this->logger->error($e);
        }
    }
}
