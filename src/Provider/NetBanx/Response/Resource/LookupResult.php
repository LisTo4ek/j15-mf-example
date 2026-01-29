<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Response\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class LookupResult
{
    #[Assert\NotBlank]
    protected string $confirmationNumber = '';

    #[Assert\NotBlank]
    protected string $merchantRefNum = '';

    #[Assert\NotBlank]
    protected string $decision = '';

    protected string $tranType = '';

    protected string $cardEnding = '';

    protected string $netbanxReference = '';

    #[JMS\Type("DateTimeImmutable<'Y-m-d\TH:i:s.uP'>")]
    #[Assert\NotBlank]
    protected ?\DateTimeImmutable $txnTime = null;

    public function getConfirmationNumber(): string
    {
        return $this->confirmationNumber;
    }

    public function getMerchantRefNum(): string
    {
        return $this->merchantRefNum;
    }

    public function getDecision(): string
    {
        return $this->decision;
    }

    public function getTranType(): string
    {
        return $this->tranType;
    }

    public function getCardEnding(): string
    {
        return $this->cardEnding;
    }

    public function getNetbanxReference(): string
    {
        return $this->netbanxReference;
    }

    public function getTxnTime(): ?\DateTimeImmutable
    {
        return $this->txnTime;
    }
}
