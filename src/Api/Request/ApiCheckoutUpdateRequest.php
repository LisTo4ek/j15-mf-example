<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Request\Resource\ApiAddress;
use App\Api\Request\Resource\ApiCheckoutItem;
use App\Api\Request\Resource\ApiCheckoutPayment;
use App\Api\Request\Resource\ApiContact;
use App\Api\Request\Resource\ApiTrip;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiCheckoutUpdateRequest extends ApiRequest
{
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

    /** @var array<ApiCheckoutPayment>|null */
    #[JMS\Type('array<' . ApiCheckoutPayment::class . '>')]
    #[Assert\Valid]
    public ?array $payments = null;

    #[OA\Property(description: 'PQ id')]
    #[Assert\Length(max: 250)]
    public ?string $pqId = null;
}
