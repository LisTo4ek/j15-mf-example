<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response;

use Symfony\Component\Validator\Constraints as Assert;

class CheckGatewayResponse extends AbstractAmexResponse
{
    protected const string SUCCESSFUL_STATUS = 'OPERATING';

    #[Assert\NotBlank]
    protected string $gatewayVersion = '';

    #[Assert\NotBlank]
    protected string $status = '';

    public function getGatewayVersion(): string
    {
        return $this->gatewayVersion;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function isSuccessful(): bool
    {
        return $this->getStatus() === self::SUCCESSFUL_STATUS;
    }
}
