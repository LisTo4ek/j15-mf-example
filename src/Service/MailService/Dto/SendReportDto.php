<?php

declare(strict_types=1);

namespace App\Service\MailService\Dto;

final readonly class SendReportDto
{
    private function __construct(
        public string $reportType,
        public string $reportLink,
        public string $userName,
        public string $userEmail,
    ) {
    }

    public static function create(
        string $reportType,
        string $reportLink,
        string $userName,
        string $userEmail,
    ): self {
        return new self($reportType, $reportLink, $userName, $userEmail);
    }
}
