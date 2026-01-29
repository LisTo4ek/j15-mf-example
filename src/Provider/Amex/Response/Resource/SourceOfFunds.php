<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

final class SourceOfFunds
{
    protected string $type = '';

    #[Assert\Valid]
    protected ?Provided $provided = null;

    public function getType(): string
    {
        return $this->type;
    }

    public function getProvided(): ?Provided
    {
        return $this->provided;
    }
}
