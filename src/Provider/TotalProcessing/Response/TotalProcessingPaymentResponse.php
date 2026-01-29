<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response;

use App\Provider\TotalProcessing\Response\Resource\PaymentCard;
use App\Provider\TotalProcessing\Response\Resource\PaymentResult;
use App\Provider\TotalProcessing\Response\Resource\Risk;
use App\Provider\TotalProcessing\Response\Resource\ThreeDSecure;
use Symfony\Component\Validator\Constraints as Assert;

class TotalProcessingPaymentResponse extends TotalProcessingResponse
{
    #[Assert\NotBlank]
    protected string $id = '';

    #[Assert\NotBlank]
    protected string $merchantTransactionId = '';

    #[Assert\NotBlank]
    protected string $paymentType = '';

    protected string $paymentBrand = '';

    #[Assert\Positive]
    protected ?float $amount = null;

    protected ?string $currency = null;

    protected ?string $descriptor = null;

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?PaymentResult $result = null;

    #[Assert\Valid]
    protected ?PaymentCard $card = null;

    #[Assert\Valid]
    protected ?Risk $risk = null;

    protected ?ThreeDSecure $threeDSecure = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function getMerchantTransactionId(): string
    {
        return $this->merchantTransactionId;
    }

    public function getPaymentType(): string
    {
        return $this->paymentType;
    }

    public function getPaymentBrand(): string
    {
        return $this->paymentBrand;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getDescriptor(): ?string
    {
        return $this->descriptor;
    }

    public function getResult(): ?PaymentResult
    {
        return $this->result;
    }

    public function getCard(): ?PaymentCard
    {
        return $this->card;
    }

    public function getRisk(): ?Risk
    {
        return $this->risk;
    }

    public function getThreeDSecure(): ?ThreeDSecure
    {
        return $this->threeDSecure;
    }
}
