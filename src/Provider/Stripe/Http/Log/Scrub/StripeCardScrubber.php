<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Http\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Scrub\ScrubberInterface;

class StripeCardScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $this->checkForPaymentIntent($request)
            ?? $this->checkForPaymentMethods($request)
            ?? $request;
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        if (\str_contains($response->body, '"card"')) {
            $patterns = $replacements = [];

            $patterns[] = '/("exp_month":)(\s*)(["]?[0-9]+["]?)/i';
            $patterns[] = '/("exp_year":)(\s*)(["]?[0-9]+["]?)/i';

            $replacements[] = '$1$2"***"';
            $replacements[] = '$1$2"***"';

            return $response->withBody(
                \preg_replace($patterns, $replacements, $response->body)
            );
        }

        return $response;
    }

    private function checkForPaymentIntent(LogRequest $request): ?LogRequest
    {
        if (\str_ends_with($request->url, '/payment_intents')) {
            $patterns = $replacements = [];

            $patterns[] = '/(%5Bcard%5D%5Bnumber%5D=)([0-9]+)([0-9]{4})/i';
            $patterns[] = '/(%5Bcard%5D%5Bexp_month%5D=)([0-9]+)/i';
            $patterns[] = '/(%5Bcard%5D%5Bexp_year%5D=)([0-9]+)/i';
            $patterns[] = '/(%5Bcard%5D%5Bcvc%5D=)([0-9]+)/i';

            $replacements[] = '$1***$3';
            $replacements[] = '$1***';
            $replacements[] = '$1***';
            $replacements[] = '$1***';

            return $request->withBody(
                \preg_replace($patterns, $replacements, $request->body)
            );
        }

        return null;
    }

    private function checkForPaymentMethods(LogRequest $request): ?LogRequest
    {
        if (
            \str_ends_with($request->url, '/payment_methods')
            || \str_ends_with($request->url, '/sources')
        ) {
            $patterns = $replacements = [];

            $patterns[] = '/(card%5Bnumber%5D=)([0-9]+)([0-9]{4})/i';
            $patterns[] = '/(card%5Bexp_month%5D=)([0-9]+)/i';
            $patterns[] = '/(card%5Bexp_year%5D=)([0-9]+)/i';
            $patterns[] = '/(card%5Bcvc%5D=)([0-9]+)/i';

            $replacements[] = '$1***$3';
            $replacements[] = '$1***';
            $replacements[] = '$1***';
            $replacements[] = '$1***';

            return $request->withBody(
                \preg_replace($patterns, $replacements, $request->body)
            );
        }

        return null;
    }
}
