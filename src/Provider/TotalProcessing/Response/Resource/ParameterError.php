<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

class ParameterError
{
    protected ?string $name = null;
    protected ?string $value = null;
    protected ?string $message = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }
}
