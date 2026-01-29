<?php

declare(strict_types=1);

namespace App\Service\Settings;

use App\Entity\Enum\SettingsType;
use App\Entity\Settings;
use App\Repository\Settings\SettingsRepository;

class SettingsService
{
    public function __construct(
        private readonly SettingsRepository $settingsRepository,
    ) {
    }

    public function getValue(string $name): string|int|bool|null
    {
        $settings = $this->settingsRepository->findByName($name);
        if (!$settings) {
            return null;
        }

        return self::getFormattedValue($settings);
    }

    private static function getFormattedValue(Settings $settings): string|int|bool
    {
        return match ($settings->getType()) {
            SettingsType::BOOLEAN => (bool) $settings->getValue(),
            SettingsType::INTEGER => (int) $settings->getValue(),
            default => $settings->getValue()
        };
    }
}
