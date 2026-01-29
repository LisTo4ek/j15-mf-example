<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum ReportStatus: string
{
    case SCHEDULED = 'scheduled';
    case IN_PROGRESS = 'in_progress';
    case FAILURE = 'failure';
    case GENERATED = 'generated';
    case LINK_SENT = 'link_sent';
    case DOWNLOADED = 'downloaded';
}
