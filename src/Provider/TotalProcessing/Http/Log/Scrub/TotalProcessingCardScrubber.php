<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Http\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Scrub\ScrubberInterface;

class TotalProcessingCardScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        if (
            \str_ends_with($request->url, '/payments')
            || \str_ends_with($request->url, '/threeDSecure')
        ) {
            $patterns = $replacements = [];

            $patterns[] = '/(card.number=)([0-9]{4})([0-9]{8})([0-9]{4})/i';
            $patterns[] = '/(card.expiryMonth=)([0-9]+)/i';
            $patterns[] = '/(card.expiryYear=)([0-9]+)/i';
            $patterns[] = '/(card.cvv=)([0-9]+)/i';

            $replacements[] = '$1***$4';
            $replacements[] = '$1***';
            $replacements[] = '$1***';
            $replacements[] = '$1***';

            return $request->withBody(
                \preg_replace($patterns, $replacements, $request->body)
            );
        }

        return $request;
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        if (\str_contains($response->body, '"card"')) {
            $patterns = $replacements = [];

            $patterns[] = '/("expiryMonth":)(\s*)(["]?[0-9]+["]?)/i';
            $patterns[] = '/("expiryYear":)(\s*)(["]?[0-9]+["]?)/i';

            $replacements[] = '$1$2"***"';
            $replacements[] = '$1$2"***"';

            return $response->withBody(
                \preg_replace($patterns, $replacements, $response->body)
            );
        }

        return $response;
    }
}
