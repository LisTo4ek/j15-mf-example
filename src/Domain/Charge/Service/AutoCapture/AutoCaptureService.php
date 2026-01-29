<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\AutoCapture;

use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\SettingsName;
use App\Entity\Enum\TripStatus;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Settings\SettingsService;

class AutoCaptureService
{
    public function __construct(
        private readonly SettingsService $settingsService,
        private readonly CheckoutChargeRepository $repository,
        private readonly AutoCaptureTimeLimitService $timeLimitService,
    ) {
    }

    /**
     * @return array<int>
     *
     * @throws \Exception
     */
    public function getScheduledIds(int $limit): array
    {
        if (!$this->isEnabled()) {
            return [];
        }

        $startId = $this->getStartId();
        $authorizedAtFrom = $this->timeLimitService->getAuthorizedStartedFrom();
        $authorizedAtTo = $this->timeLimitService->getAuthorizedLimitTime();
        $mutator = $this->repository->buildMutator()
            ->select('id')
            ->withIdGreaterOrEqualThan($startId)
            ->withTripStatuses(TripStatus::SUITABLE_FOR_AUTO_CAPTURE)
            ->withStatuses(CheckoutChargeStatus::AUTHORIZED)
            ->withTypes(CheckoutChargeType::PAYMENT)
            ->withPaymentOptions([PaymentOption::CARD, PaymentOption::CARD_TOKEN])
            ->authorizedGreaterThan($authorizedAtFrom)
            ->authorizedLessThan($authorizedAtTo)
            ->limit($limit)
            ->orderBy('id');

        return $this->repository->fetchColumn($mutator);
    }

    private function isEnabled(): bool
    {
        $value = $this->settingsService->getValue(SettingsName::AUTO_CAPTURE_ENABLED);

        return (bool) $value;
    }

    private function getStartId(): int
    {
        $value = $this->settingsService->getValue(SettingsName::AUTO_CAPTURE_START_ID);

        return (int) ($value ?? 1);
    }
}
