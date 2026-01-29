<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\TripStatus;

use App\Entity\Enum\SettingsName;
use App\Service\Settings\SettingsService;

class CheckTripStatusTimeLimitService
{
    private const int DEFAULT_AUTHORIZED_LESS_THAN_DAYS_AGO = 14;

    public function __construct(
        private readonly SettingsService $settingsService,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function getAuthorizedStartedFrom(?\DateTimeImmutable $now = null): \DateTimeImmutable
    {
        $days = (int) $this->settingsService->getValue(SettingsName::CHECK_TRIP_STATUS_LESS_DAYS_AGO);
        $days = $days ?: self::DEFAULT_AUTHORIZED_LESS_THAN_DAYS_AGO;

        $interval = new \DateInterval('P' . $days . 'D');

        $now ??= new \DateTimeImmutable();

        return $now->sub($interval);
    }

    public function getAuthorizedLimitTime(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }
}
