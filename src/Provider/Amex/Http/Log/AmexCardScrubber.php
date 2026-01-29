<?php

declare(strict_types=1);

namespace App\Provider\Amex\Http\Log;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Scrub\ScrubberInterface;

class AmexCardScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        $patterns = $replacements = [];

        $patterns[] = '/(.*)("number":")([0-9]+)([0-9]{4})(.*)/i';
        $patterns[] = '/(.*)("securityCode":")([0-9]+)(.*)/i';
        $patterns[] = '/(.*)("month":")([0-9]+)(.*)/i';
        $patterns[] = '/(.*)("year":")([0-9]+)(.*)/i';

        $replacements[] = '$1$2****$4$5';
        $replacements[] = '$1$2***$4';
        $replacements[] = '$1$2**$4';
        $replacements[] = '$1$2**$4';

        return $request->withBody(
            \preg_replace($patterns, $replacements, $request->body)
        );
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response;
    }
}
