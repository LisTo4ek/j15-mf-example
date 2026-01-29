<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class ApiReportChargesParameters
{
    #[JMS\Inline]
    #[Assert\NotNull]
    #[Assert\Valid]
    protected ?ApiChargeFilter $filter = null;

    #[JMS\Inline]
    #[Assert\NotNull]
    #[Assert\Valid]
    protected ?ApiChargeSorting $sorting = null;

    public function getFilter(): ApiChargeFilter
    {
        return $this->filter ?? new ApiChargeFilter();
    }

    public function getSorting(): ApiChargeSorting
    {
        return $this->sorting ?? new ApiChargeSorting();
    }
}
