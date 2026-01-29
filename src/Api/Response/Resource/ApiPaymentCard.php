<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use App\Api\OpenApi\Property\OACardBrand;
use App\Entity\Enum\CardBrand;
use JMS\Serializer\Annotation as JMS;

readonly class ApiPaymentCard
{
    public function __construct(
        public int $id,
        public string $cardholderName,
        #[OACardBrand]
        #[JMS\Type('enum')]
        public CardBrand $brand,
        public string $last4Digits,
    ) {
    }
}
