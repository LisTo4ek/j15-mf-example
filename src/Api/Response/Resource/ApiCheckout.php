<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

use App\Api\OpenApi\Property\OACheckoutFlowType;
use App\Api\OpenApi\Property\OACheckoutStatus;
use App\Api\OpenApi\Property\OACurrency;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;

readonly class ApiCheckout
{
    /**
     * @param array<string>             $paymentOptions
     * @param array<ApiCheckoutItem>    $items
     * @param array<ApiCheckoutPayment> $payments
     * @param array<ApiCheckoutCharge>  $charges
     */
    public function __construct(
        #[JMS\Type('string')]
        public Uuid $id,
        #[OA\Property(description: 'External reference, f.i.: ticket id')]
        public ?string $refId,
        #[OA\Property(description: 'PQ id')]
        public ?string $pqId,
        #[OACheckoutFlowType]
        #[JMS\Type('enum')]
        public ?CheckoutFlowType $flowType,
        #[OA\Property(description: 'Attribute revenue')]
        public ?bool $isRevenue,
        #[OA\Property(description: 'Locale', example: 'en_GB')]
        public string $locale,
        #[OA\Property(description: 'IP address. V4 or V6 format')]
        public string $ip,
        #[OA\Property(description: 'User agent')]
        public string $userAgent,
        public int $amount,
        public int $chargingAmount,
        public int $discountAmount,
        public int $capturedAmount,
        #[OACurrency]
        #[JMS\Type('enum')]
        public Currency $currency,
        public ?ApiCustomer $customer,
        public ApiTrip $trip,
        public ApiContact $billingContact,
        public ApiAddress $billingAddress,
        #[OACheckoutStatus]
        #[JMS\Type('enum')]
        public CheckoutStatus $status,
        #[JMS\Type('array<string>')]
        public array $paymentOptions,
        #[JMS\Type('array<' . ApiCheckoutItem::class . '>')]
        public array $items,
        #[JMS\Type('array<' . ApiCheckoutPayment::class . '>')]
        public array $payments,
        #[JMS\Type('array<' . ApiCheckoutCharge::class . '>')]
        public array $charges,
        public ?string $confirmUrl,
        public \DateTimeImmutable $createdAt,
    ) {
    }
}
