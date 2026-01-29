<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class AuthorizationHeaderScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request->withHeaders(
            $this->scrubHeaders($request->headers)
        );
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response->withHeaders(
            $this->scrubHeaders($response->headers)
        );
    }

    /**
     * @param array<string, mixed> $headers
     *
     * @return array<string, mixed>
     */
    private function scrubHeaders(array $headers): array
    {
        $values = [];
        foreach ($headers as $key => $value) {
            $values[$key] = match (\strtolower($key)) {
                'authorization' => '***',
                default => $value,
            };
        }

        return $values;
    }
}
