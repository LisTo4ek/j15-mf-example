<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class DummyScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request;
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response;
    }
}
