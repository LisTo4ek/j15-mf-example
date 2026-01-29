<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

final class Response
{
    protected string $gatewayCode = '';

    protected string $gatewayRecommendation = '';

    public function getGatewayCode(): string
    {
        return $this->gatewayCode;
    }

    public function getGatewayRecommendation(): string
    {
        return $this->gatewayRecommendation;
    }
}
