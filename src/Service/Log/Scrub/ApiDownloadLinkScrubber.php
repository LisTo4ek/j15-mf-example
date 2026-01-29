<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class ApiDownloadLinkScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request;
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response->withBody(
            $this->scrub($response->body)
        );
    }

    private function scrub(string $value): string
    {
        if (\str_contains($value, 'download_link')) {
            $patterns = $replacements = [];

            $patterns[] = '/("download_link":)(\s*)"([^"]+)"/i';

            $replacements[] = '$1$2"***"';

            $value = \preg_replace($patterns, $replacements, $value);
        }

        return $value;
    }
}
