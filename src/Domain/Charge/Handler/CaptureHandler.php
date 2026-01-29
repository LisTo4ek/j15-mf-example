<?php

declare(strict_types=1);

namespace App\Domain\Charge\Handler;

use App\Domain\Charge\Message\AsyncAutoCaptureMessage;
use App\Domain\Charge\Message\CaptureMessage;
use App\Domain\Charge\Service\Capture\CaptureService;
use App\Domain\Charge\Service\CheckStatus\CheckStatusService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\SettingsName;
use App\Entity\Enum\TransactionType;
use App\Entity\Enum\TripStatus;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Log\ExceptionLogger;
use App\Service\Settings\SettingsService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

final readonly class CaptureHandler
{
    public function __construct(
        private CheckoutChargeRepository $repository,
        private CheckStatusService $checkStatusService,
        private CaptureService $captureService,
        private SettingsService $settingsService,
        private ExceptionLogger $logger,
    ) {
    }

    #[AsMessageHandler]
    public function handleSync(CaptureMessage $message): HandlerResultDto
    {
        return $this->process($message->charge, $message->amount, false);
    }

    #[AsMessageHandler]
    public function handleAsync(AsyncAutoCaptureMessage $message): void
    {
        $charge = $this->repository->find($message->chargeId);
        if (!$charge) {
            return;
        }

        if (
            !self::isChargeValid($charge)
            || !$this->checkBeforeProcessing($charge)
            || !$this->suitableForAutoCapture($charge)
        ) {
            return;
        }

        $this->process($charge, null, true);
        $this->checkAfterProcessing($charge);
    }

    private function process(CheckoutCharge $charge, ?float $amount, bool $auto): HandlerResultDto
    {
        try {
            $dto = $this->captureService->capture($charge, $amount, $auto);
            if (!$dto) {
                return HandlerResultDto::create(
                    ResultStatus::VALIDATION_ERROR,
                    $charge,
                    'Capture is not supported.'
                );
            }

            return HandlerResultDto::ok($charge);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR, $charge);
        }
    }

    private static function isChargeValid(CheckoutCharge $charge): bool
    {
        if ($charge->getStatus() !== CheckoutChargeStatus::AUTHORIZED) {
            return false;
        }

        if ($charge->findTransaction(TransactionType::CAPTURE)) {
            return false;
        }

        return true;
    }

    private function checkBeforeProcessing(CheckoutCharge $charge): bool
    {
        $this->checkStatusService->checkStatus($charge, true);

        return self::isChargeValid($charge);
    }

    private function checkAfterProcessing(CheckoutCharge $charge): void
    {
        if ($charge->getStatus() !== CheckoutChargeStatus::AUTO_CAPTURED) {
            $this->checkStatusService->checkStatus($charge, true);
        }
    }

    private function suitableForAutoCapture(CheckoutCharge $charge): bool
    {
        if (!$this->settingsService->getValue(SettingsName::CHECK_TRIP_STATUS_ENABLED)) {
            return true;
        }

        $tripStatus = $charge->getTripStatus();

        return $tripStatus && \in_array($tripStatus, TripStatus::SUITABLE_FOR_AUTO_CAPTURE, true);
    }
}
