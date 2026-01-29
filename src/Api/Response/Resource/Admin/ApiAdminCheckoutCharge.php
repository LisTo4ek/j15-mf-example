<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use App\Api\OpenApi\Property\OACheckoutChargeStatus;
use App\Api\OpenApi\Property\OACheckoutChargeType;
use App\Api\OpenApi\Property\OACurrency;
use App\Api\OpenApi\Property\OAPaymentOption;
use App\Api\OpenApi\Property\OAProvider;
use App\Api\OpenApi\Property\OAThreeDSStatus;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\ThreeDSecureStatus;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Uid\Uuid;

readonly class ApiAdminCheckoutCharge
{
    /**
     * @param array<int>                 $itemIds
     * @param array<ApiAdminTransaction> $transactions
     */
    public function __construct(
        public int $id,
        #[JMS\Type('string')]
        public Uuid $checkoutId,
        #[OAProvider]
        #[JMS\Type('enum')]
        public ?Provider $provider,
        public ?string $providerRefId,
        public ?string $providerTransactionId,
        public ?bool $check3ds,
        #[OAThreeDSStatus]
        #[JMS\Type('enum')]
        public ?ThreeDSecureStatus $status3ds,
        public ?string $declineReason,
        public int $paymentId,
        public array $itemIds,
        #[OACheckoutChargeStatus]
        #[JMS\Type('enum')]
        public CheckoutChargeStatus $status,
        #[OACheckoutChargeType]
        #[JMS\Type('enum')]
        public CheckoutChargeType $type,
        #[OAPaymentOption]
        #[JMS\Type('enum')]
        public PaymentOption $paymentOption,
        public int $amount,
        public int $capturedAmount,
        #[OACurrency]
        #[JMS\Type('enum')]
        public Currency $currency,
        #[JMS\Type('array<' . ApiAdminTransaction::class . '>')]
        public array $transactions,
        public ?string $confirmUrl,
        public ?\DateTimeImmutable $updatedAt,
        public \DateTimeImmutable $createdAt,
        public ?string $tripId,
        public ?string $merchantId,
    ) {
    }
}
