<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Response;

abstract class NetBanxPaymentResponse extends NetBanxResponse
{
    public function getId(): string
    {
        return $this->getConfirmationNumber();
    }

    public function getStatus(): string
    {
        return $this->getDecision();
    }
}
