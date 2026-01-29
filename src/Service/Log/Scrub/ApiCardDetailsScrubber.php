<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class ApiCardDetailsScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request->withBody(
            $this->scrub($request->body)
        );
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response;
    }

    private function scrub(string $value): string
    {
        $patterns = $replacements = [];

        // Card details in request.
        if (\str_contains($value, 'card_details')) {
            // $patterns[] = '/("cardholder_name":)(\s*)"([^\"]+)"/i';
            $patterns[] = '/("card_number":)(\s*)"([0-9]+)([0-9]{4})"/i';
            $patterns[] = '/("card_security_code":)(\s*)"([0-9]+)"/i';
            $patterns[] = '/("card_exp_month":)(\s*)"([0-9]+)"/i';
            $patterns[] = '/("card_exp_year":)(\s*)"([0-9]+)"/i';

            // $replacements[] = '$1$2"***"';
            $replacements[] = '$1$2"***$4"';
            $replacements[] = '$1$2"***"';
            $replacements[] = '$1$2"***"';
            $replacements[] = '$1$2"***"';
        }

        if (\str_contains($value, 'card_token_details')) {
            $patterns[] = '/("cvv":)(\s*)"([^"]+)"/i';
            $replacements[] = '$1$2"***"';
        }

        if ($patterns) {
            $value = \preg_replace($patterns, $replacements, $value);
        }

        return $value;
    }
}
