<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Response;

use App\Entity\Enum\ReportType;

// TODO: move requirements somewhere in common place.
abstract class OARequirements
{
    public const string UUID_MASK = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}+';
    public const string DIGIT_MASK = '\d+';
    public const string HASH_MASK = '^.+$';
    public const string POINTS = '[a-z_]+';
    public const string REPORTS = ReportType::CHARGES->value;
}
