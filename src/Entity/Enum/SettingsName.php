<?php

declare(strict_types=1);

namespace App\Entity\Enum;

abstract class SettingsName
{
    public const string AUTO_CAPTURE_ENABLED = 'auto_capture_enabled';
    public const string AUTO_CAPTURE_DELAY_HOURS = 'auto_capture_delay_hours';
    public const string AUTO_CAPTURE_START_ID = 'auto_capture_start_id';
    public const string AUTO_CAPTURE_AUTHORIZED_LATER_THAN_DAYS_AGO = 'auto_capture_authorized_later_than_days_ago';
    public const string CHECK_TRIP_STATUS_ENABLED = 'check_trip_status_enabled';
    public const string CHECK_TRIP_STATUS_LESS_DAYS_AGO = 'check_trip_status_less_days_ago';
}
