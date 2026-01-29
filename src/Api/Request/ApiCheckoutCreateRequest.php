<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\OpenApi\Property\OACheckoutFlowType;
use App\Api\Request\Resource\ApiAddress;
use App\Api\Request\Resource\ApiCheckoutItem;
use App\Api\Request\Resource\ApiContact;
use App\Api\Request\Resource\ApiCustomer;
use App\Api\Request\Resource\ApiTrip;
use App\Api\Validation as ApiAssert;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\GroupSequence;
use Symfony\Component\Validator\GroupSequenceProviderInterface;

#[Assert\GroupSequenceProvider]
class ApiCheckoutCreateRequest extends ApiRequest implements ApiUserAgentParamInterface, GroupSequenceProviderInterface
{
    private const string GROUP_AMOUNT = 'AMOUNT';

    #[OA\Property(description: 'External reference, f.i.: ticket id')]
    public ?string $refId = null;

    #[OA\Property(description: 'PQ id')]
    #[Assert\Length(max: 250)]
    public ?string $pqId = null;

    #[OACheckoutFlowType]
    #[ApiAssert\ContainsValidEnumValue(enumClass: CheckoutFlowType::class)]
    public ?string $flowType = null;

    #[OA\Property(description: 'Attribute revenue')]
    public ?bool $isRevenue = null;

    #[OA\Property(description: 'Locale', example: 'en_GB')]
    #[Assert\NotBlank]
    #[Assert\Locale]
    public ?string $locale = null;

    #[OA\Property(description: 'IP address. V4 or V6 format')]
    #[Assert\NotBlank]
    #[Assert\Ip(version: Assert\Ip::ALL, normalizer: 'trim')]
    public ?string $ip = null;

    #[OA\Property(description: 'User agent')]
    #[Assert\NotBlank]
    public ?string $userAgent = null;

    #[Assert\NotBlank(
        groups: [self::GROUP_AMOUNT]
    )]
    #[Assert\Type(type: 'integer')]
    #[Assert\Positive]
    public ?int $amount = null;

    #[OA\Property(description: 'ISO 4217:2015 3-letters currency code', example: 'USD')]
    #[Assert\NotBlank]
    #[Assert\Currency]
    #[ApiAssert\ContainsValidEnumValue(enumClass: Currency::class)]
    public ?string $currency = null;

    #[Assert\Valid]
    public ?ApiCustomer $customer = null;

    #[Assert\Valid]
    public ?ApiTrip $trip = null;

    #[Assert\Valid]
    public ?ApiContact $billingContact = null;

    #[Assert\Valid]
    public ?ApiAddress $billingAddress = null;

    /** @var array<ApiCheckoutItem>|null */
    #[JMS\Type('array<' . ApiCheckoutItem::class . '>')]
    #[Assert\Valid]
    public ?array $items = null;

    #[Assert\Uuid]
    public ?string $idempotencyKey = null;

    public function getUserAgent(): string
    {
        return $this->userAgent ?? '';
    }

    public function setUserAgent(string $userAgent): void
    {
        $this->userAgent = $userAgent;
    }

    public function getGroupSequence(): array|GroupSequence
    {
        $groups = [];
        if (!$this->items) {
            $groups[] = self::GROUP_AMOUNT;
        }

        $groups[] = ['ApiCheckoutCreateRequest'];

        return $groups;
    }
}
