<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class DecryptScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request;
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        if (\str_starts_with($response->logRequest->url, '/api/admin/decrypt/')) {
            return $response->withBody(\preg_replace(
                ['/("value":\s*)"([^\"]+)"/i'],
                ['$1"***"'],
                $response->body
            ));
        }

        return $response;
    }
}
