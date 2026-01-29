<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

interface ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest;

    public function scrubResponse(LogResponse $response): LogResponse;
}
