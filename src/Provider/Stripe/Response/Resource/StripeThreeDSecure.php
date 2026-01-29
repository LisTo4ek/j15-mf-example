<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

final class StripeThreeDSecure
{
    #[JMS\SerializedName('authentication_flow')]
    protected ?string $authenticationFlow = null;

    protected ?string $result = null;

    #[JMS\SerializedName('result_reason')]
    protected ?string $resultReason = null;

    public function getAuthenticationFlow(): ?string
    {
        return $this->authenticationFlow;
    }

    public function getResult(): ?string
    {
        return $this->result;
    }

    public function getResultReason(): ?string
    {
        return $this->resultReason;
    }
}
