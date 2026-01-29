<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\AutoCapture;

use App\Entity\Enum\SettingsName;
use App\Service\Settings\SettingsService;

class AutoCaptureTimeLimitService
{
    private const int DEFAULT_HOURS = 72;
    private const int DEFAULT_AUTHORIZED_LATER_THAN_DAYS_AGO = 14;

    public function __construct(
        private readonly SettingsService $settingsService,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function getAuthorizedStartedFrom(?\DateTimeImmutable $now = null): \DateTimeImmutable
    {
        $days = (int) $this->settingsService->getValue(SettingsName::AUTO_CAPTURE_AUTHORIZED_LATER_THAN_DAYS_AGO);
        $days = $days ?: self::DEFAULT_AUTHORIZED_LATER_THAN_DAYS_AGO;

        $interval = new \DateInterval('P' . $days . 'D');

        $now ??= new \DateTimeImmutable();

        return $now->sub($interval);
    }

    /**
     * @throws \Exception
     */
    public function getAuthorizedLimitTime(?\DateTimeImmutable $now = null): \DateTimeImmutable
    {
        $hours = (int) $this->settingsService->getValue(SettingsName::AUTO_CAPTURE_DELAY_HOURS);
        $hours = $hours ?: self::DEFAULT_HOURS;

        $interval = new \DateInterval('PT' . $hours . 'H');

        $now ??= new \DateTimeImmutable();
        $nowWeek = (int) $now->format('W');
        $nowDayOfTheWeek = (int) $now->format('w');

        $exp = $now->sub($interval);
        $expWeek = (int) $exp->format('W');

        $shiftDays = ($nowWeek - $expWeek) * 2;
        if ($nowDayOfTheWeek === 0) {
            // Sunday
            $shiftDays += 2;
        } elseif ($nowDayOfTheWeek === 6) {
            // Saturday
            $shiftDays += 1;
        }

        if ($shiftDays > 0) {
            $exp = $exp->sub(new \DateInterval('P' . $shiftDays . 'D'));
        }

        return $exp;
    }
}
