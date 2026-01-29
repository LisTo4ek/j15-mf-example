<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class ContainsReportNotExpiredDownloadLink extends Constraint
{
    public const string REPORT_EXPIRED_DOWNLOAD_LINK_ERROR = 'a4be3c6f-8709-431a-96c9-05542c544ce5';

    public string $message = 'Report download link has been expired.';
}
