<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class TpPayment
{
    #[Assert\NotBlank]
    public ?string $id = null;

    public ?string $referencedId = null;

    #[Assert\NotBlank]
    public ?string $paymentType = null;

    public ?string $paymentBrand = null;

    #[JMS\Type("DateTimeImmutable<'Y-m-d H:i:sO'>")]
    public ?\DateTimeImmutable $timestamp = null;

    #[Assert\Positive]
    public ?float $amount = null;

    public ?string $currency = null;

    public ?string $descriptor = null;

    #[Assert\NotBlank]
    public ?string $merchantTransactionId = null;

    #[Assert\NotBlank]
    #[Assert\Valid]
    public ?TpResult $result = null;

    #[Assert\Valid]
    public ?TpCard $card = null;

    #[Assert\Valid]
    public ?TpCustomer $customer = null;

    #[Assert\Valid]
    public ?TpThreeDSecure $threeDSecure = null;

    #[Assert\Valid]
    public ?TpRisk $risk = null;
}
