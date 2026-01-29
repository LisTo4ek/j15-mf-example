<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\TripStatus;

use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\SettingsName;
use App\Repository\Checkout\CheckoutRepository;
use App\Service\Settings\SettingsService;

class TripStatusService
{
    public function __construct(
        private readonly SettingsService $settingsService,
        private readonly CheckTripStatusTimeLimitService $timeLimitService,
        private readonly CheckoutRepository $repository,
    ) {
    }

    /**
     * @return array<string>
     *
     * @throws \Exception
     */
    public function getScheduledIds(): array
    {
        if (!$this->isEnabled()) {
            return [];
        }

        $authorizedAtFrom = $this->timeLimitService->getAuthorizedStartedFrom();
        $authorizedAtTo = $this->timeLimitService->getAuthorizedLimitTime();

        $mutator = $this->repository->buildMutator()
            ->select('id')
            ->withTripStatusesSuitableForUpdate()
            ->withChargeStatuses(CheckoutChargeStatus::AUTHORIZED)
            ->withChargeTypes(CheckoutChargeType::PAYMENT)
            ->withChargeAuthorizedBetween($authorizedAtFrom, $authorizedAtTo)
            ->orderBy('id');

        return $this->repository->fetchColumn($mutator);
    }

    private function isEnabled(): bool
    {
        $value = $this->settingsService->getValue(SettingsName::CHECK_TRIP_STATUS_ENABLED);

        return (bool) $value;
    }
}
