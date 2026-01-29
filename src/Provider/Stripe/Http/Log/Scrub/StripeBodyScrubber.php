<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Http\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Scrub\ScrubberInterface;

class StripeBodyScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request
            ->withBody($this->scrubBody($request->body));
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response
            ->withBody($this->scrubBody($response->body));
    }

    private function scrubBody(string $body): string
    {
        return \preg_replace(
            [
                '/("client_secret":\s*)"([a-z0-9_]+)"/i',
                '/(client_secret=)([^"&]+)/i',
            ],
            [
                '$1"***"',
                '$1---',
            ],
            $body
        );
    }
}
