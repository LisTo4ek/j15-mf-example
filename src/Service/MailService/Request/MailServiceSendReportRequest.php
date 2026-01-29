<?php

declare(strict_types=1);

namespace App\Service\MailService\Request;

use App\Service\MailService\Response\MailServiceSendReportResponse;
use Symfony\Component\Validator\Constraints as Assert;

final class MailServiceSendReportRequest extends MailServiceRequest
{
    private const string MAIL_TYPE = 'ps.report.download';

    public function __construct(
        #[Assert\NotBlank]
        public readonly string $reportType,
        #[Assert\NotBlank]
        public readonly string $reportLink,
        public readonly string $userName,
        public readonly string $userEmail,
        string $accessKey,
    ) {
        parent::__construct($accessKey);
    }

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    public function getUri(): string
    {
        return '/api/v1/mails/send/' . self::MAIL_TYPE;
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return MailServiceSendReportResponse::class;
    }
}
