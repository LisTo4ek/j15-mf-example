<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use App\Api\OpenApi\Property\OACheckoutItemType;
use App\Entity\Enum\CheckoutItemType;
use JMS\Serializer\Annotation as JMS;

readonly class ApiCheckoutItem
{
    public function __construct(
        public int $id,
        public int $amount,
        #[OACheckoutItemType]
        #[JMS\Type('enum')]
        public CheckoutItemType $type,
        public string $description,
        public bool $amountDiff,
    ) {
    }
}
