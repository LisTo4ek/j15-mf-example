<?php

declare(strict_types=1);

namespace App\Api\Resolver;

use App\Repository\Points\PointsRepository;
use App\Repository\PointsCard\PointsCardRepository;
use App\Repository\Report\ReportRepository;

abstract class RepositoryMap
{
    /**
     * @see PointsCardRepository::findByIdAndPointsType()
     */
    public const string POINTS_CARD_FIND_EXPR = 'repository.findByIdAndPointsType(id,type)';

    public const string POINTS_CARD_FIND_MSG = 'Points card not found';

    /**
     * @see PointsRepository::find()
     */
    public const string POINTS_FIND_EXPR = 'repository.find(type)';

    public const string POINTS_FIND_MSG = 'Points not found';

    /**
     * @see ReportRepository::findOneByCode()
     */
    public const string REPORT_FIND_EXPR = 'repository.findOneByCode(reportCode)';

    public const string REPORT_FIND_MSG = 'Report not found';
}
