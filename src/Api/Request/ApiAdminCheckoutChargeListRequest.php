<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Request\Resource\ApiChargeFilter;
use App\Api\Validation\ContainsValidEnumValue;
use App\Domain\Charge\Enum\ChargeListSortByEnum;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class ApiAdminCheckoutChargeListRequest extends ApiListRequest
{
    #[JMS\Inline]
    #[Assert\NotNull]
    #[Assert\Valid]
    protected ?ApiChargeFilter $filter = null;

    #[ContainsValidEnumValue(ChargeListSortByEnum::class)]
    protected string $sortBy = ''; // TODO: refactor sorting parameters

    public function getFilter(): ApiChargeFilter
    {
        return $this->filter ?? new ApiChargeFilter();
    }
}
