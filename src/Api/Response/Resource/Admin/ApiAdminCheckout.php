<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use App\Api\OpenApi\Property\OACheckoutFlowType;
use App\Api\OpenApi\Property\OACheckoutStatus;
use App\Api\OpenApi\Property\OACurrency;
use App\Api\OpenApi\Property\OATripStatus;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\TripStatus;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;

readonly class ApiAdminCheckout
{
    /**
     * @param array<string>                  $paymentOptions
     * @param array<ApiAdminCheckoutItem>    $items
     * @param array<ApiAdminCheckoutPayment> $payments
     * @param array<ApiAdminCheckoutCharge>  $charges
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
        public int $capturedAmount,
        public int $chargingAmount,
        public int $discountAmount,
        #[OACurrency]
        #[JMS\Type('enum')]
        public Currency $currency,
        public ?ApiAdminCustomer $customer,
        public ApiAdminTrip $trip,
        public ApiAdminContact $billingContact,
        public ApiAdminAddress $billingAddress,
        #[OACheckoutStatus]
        #[JMS\Type('enum')]
        public CheckoutStatus $status,
        #[JMS\Type('enum')]
        #[OATripStatus]
        public ?TripStatus $tripStatus,
        #[JMS\Type('array<string>')]
        public array $paymentOptions,
        #[JMS\Type('array<' . ApiAdminCheckoutItem::class . '>')]
        public array $items,
        #[JMS\Type('array<' . ApiAdminCheckoutPayment::class . '>')]
        public array $payments,
        #[JMS\Type('array<' . ApiAdminCheckoutCharge::class . '>')]
        public array $charges,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $tripStatusUpdatedAt,
    ) {
    }
}
