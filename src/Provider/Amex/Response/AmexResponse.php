<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response;

use Symfony\Component\Validator\Constraints as Assert;

abstract class AmexResponse extends AbstractAmexResponse
{
    protected string $correlationId = '';

    #[Assert\NotBlank]
    protected string $result = '';

    protected string $version = '';

    public function getCorrelationId(): string
    {
        return $this->correlationId;
    }

    public function getResult(): string
    {
        return $this->result;
    }

    public function getVersion(): string
    {
        return $this->version;
    }
}
