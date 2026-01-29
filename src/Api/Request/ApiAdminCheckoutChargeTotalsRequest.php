<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Request\Resource\ApiChargeFilter;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class ApiAdminCheckoutChargeTotalsRequest extends ApiRequest
{
    #[JMS\Inline]
    #[Assert\NotNull]
    #[Assert\Valid]
    protected ?ApiChargeFilter $filter = null;

    public function getFilter(): ApiChargeFilter
    {
        return $this->filter ?? new ApiChargeFilter();
    }
}
