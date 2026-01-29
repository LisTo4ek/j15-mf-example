<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response\Resource;

class TpParameterError
{
    public ?string $name = null;

    public ?string $value = null;

    public ?string $message = null;
}
