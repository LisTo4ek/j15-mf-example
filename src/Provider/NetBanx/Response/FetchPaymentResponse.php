<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Response;

use App\Provider\NetBanx\Response\Resource\LookupResult;
use Symfony\Component\Validator\Constraints as Assert;

final class FetchPaymentResponse extends NetBanxPaymentResponse
{
    #[Assert\Valid]
    #[Assert\NotBlank]
    protected ?LookupResult $txnLookupResult = null;

    public function getTxnLookupResult(): ?LookupResult
    {
        return $this->txnLookupResult;
    }

    public function getId(): string
    {
        return $this->getTxnLookupResult()?->getConfirmationNumber() ?? '';
    }

    public function getStatus(): string
    {
        return $this->getTxnLookupResult()?->getDecision() ?? '';
    }
}
