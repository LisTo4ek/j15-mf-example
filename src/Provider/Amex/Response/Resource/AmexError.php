<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

class AmexError
{
    protected string $cause = '';

    protected string $explanation = '';

    public function getCause(): string
    {
        return $this->cause;
    }

    public function getExplanation(): string
    {
        return $this->explanation;
    }
}
