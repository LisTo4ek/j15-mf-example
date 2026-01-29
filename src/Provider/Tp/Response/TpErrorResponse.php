<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response;

class TpErrorResponse extends TpResponse
{
    public int $httpStatusCode = 0;
}
