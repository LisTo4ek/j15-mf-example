<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Request\Resource;

final class CustomerBrowser
{
    private function __construct(
        protected readonly string $acceptHeader,
        protected readonly int $screenColorDepth,
        protected readonly bool $javaEnabled,
        protected readonly bool $javascriptEnabled,
        protected readonly string $language,
        protected readonly int $screenHeight,
        protected readonly int $screenWidth,
        protected readonly int $challengeWindow,
        protected readonly int $timezone,
        protected readonly string $userAgent,
    ) {
    }

    public static function create(
        string $userAgent,
        string $acceptHeader = 'text/html',
        int $screenColorDepth = 48,
        bool $javaEnabled = false,
        bool $javascriptEnabled = true,
        string $language = 'en',
        int $screenHeight = 1080,
        int $screenWidth = 1920,
        int $challengeWindow = 5,
        int $timezone = 60,
    ): self {
        return new self(
            $acceptHeader,
            $screenColorDepth,
            $javaEnabled,
            $javascriptEnabled,
            $language,
            $screenHeight,
            $screenWidth,
            $challengeWindow,
            $timezone,
            $userAgent
        );
    }
}
