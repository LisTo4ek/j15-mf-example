<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use App\Api\OpenApi\Property\OACheckoutStatus;
use App\Api\OpenApi\Property\OAPaymentOption;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\PaymentOption;
use JMS\Serializer\Annotation as JMS;

readonly class ApiCheckoutPayment
{
    public function __construct(
        public int $id,
        #[OACheckoutStatus]
        #[JMS\Type('enum')]
        public CheckoutStatus $status,
        #[OAPaymentOption]
        #[JMS\Type('enum')]
        public PaymentOption $paymentOption,
        public int $amount,
        public ?string $token,
        public ?ApiPaymentCard $paymentCard,
        public ?ApiPaymentPoints $paymentPoints,
        public ?ApiPaymentVoucher $paymentVoucher,
        public ?ApiPaymentPromoCode $paymentPromoCode,
    ) {
    }
}
