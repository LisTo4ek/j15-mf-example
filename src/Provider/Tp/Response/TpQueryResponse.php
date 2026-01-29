<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response;

use App\Provider\Tp\Response\Resource\TpPayment;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class TpQueryResponse extends TpResponse
{
    /** @var array<TpPayment>|null */
    #[JMS\Type('array<' . TpPayment::class . '>')]
    #[Assert\Valid]
    public ?array $payments = null;
}
