<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use App\Api\OpenApi\Property\OACardValidationStatus;
use App\Api\OpenApi\Property\OACheckoutStatus;
use App\Api\OpenApi\Property\OAClientVerificationStatus;
use App\Api\OpenApi\Property\OAPaymentOption;
use App\Api\Response\Resource\ApiPaymentPromoCode;
use App\Api\Response\Resource\ApiPaymentVoucher;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\ClientVerificationStatus;
use App\Entity\Enum\PaymentOption;
use JMS\Serializer\Annotation as JMS;

readonly class ApiAdminCheckoutPayment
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
        public ?ApiAdminPaymentCard $paymentCard,
        public ?ApiAdminPaymentPoints $paymentPoints,
        public ?ApiAdminPaymentAffirm $paymentAffirm,
        public ?ApiPaymentVoucher $paymentVoucher,
        public ?ApiPaymentPromoCode $paymentPromoCode,
        #[OAClientVerificationStatus]
        #[JMS\Type('enum')]
        public ?ClientVerificationStatus $clientVerification,
        #[OACardValidationStatus]
        #[JMS\Type('enum')]
        public ?CardValidationStatus $cardValidation,
    ) {
    }
}
