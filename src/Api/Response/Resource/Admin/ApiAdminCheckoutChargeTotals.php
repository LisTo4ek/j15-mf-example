<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use App\Api\OpenApi\Property\OACheckoutChargeStatus;
use App\Api\OpenApi\Property\OACurrency;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Currency;
use JMS\Serializer\Annotation as JMS;

readonly class ApiAdminCheckoutChargeTotals
{
    public function __construct(
        public int $totalAmount,
        public int $totalCount,
        #[JMS\Type('enum')]
        #[OACurrency]
        public Currency $currency,
        #[JMS\Type('enum')]
        #[OACheckoutChargeStatus]
        public CheckoutChargeStatus $status,
    ) {
    }
}
