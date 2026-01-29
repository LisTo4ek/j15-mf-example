<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use App\Api\OpenApi\Property\OACheckoutChargeStatus;
use App\Api\OpenApi\Property\OACurrency;
use App\Api\OpenApi\Property\OAPaymentOption;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Uid\Uuid;

readonly class ApiCheckoutCharge
{
    /**
     * @param array<int> $itemIds
     */
    public function __construct(
        public int $id,
        #[JMS\Type('string')]
        public Uuid $checkoutId,
        public int $paymentId,
        public array $itemIds,
        #[OACheckoutChargeStatus]
        #[JMS\Type('enum')]
        public CheckoutChargeStatus $status,
        #[OAPaymentOption]
        #[JMS\Type('enum')]
        public PaymentOption $paymentOption,
        public int $amount,
        public int $capturedAmount,
        #[OACurrency]
        #[JMS\Type('enum')]
        public Currency $currency,
        public ?string $confirmUrl,
    ) {
    }
}
