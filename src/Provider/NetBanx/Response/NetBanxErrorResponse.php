<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Response;

final class NetBanxErrorResponse extends NetBanxResponse
{
    public function getError(): string
    {
        return $this->getDescription();
    }
}
