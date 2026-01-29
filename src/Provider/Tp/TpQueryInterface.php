<?php

declare(strict_types=1);

namespace App\Provider\Tp;

use App\Provider\Tp\Request\TpQueryRequest;
use App\Provider\Tp\Response\TpResponse;

interface TpQueryInterface
{
    public function query(TpQueryRequest $request): ?TpResponse;
}
