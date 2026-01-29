<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class ChainScrubber implements ScrubberInterface
{
    /**
     * @param array<ScrubberInterface> $scrubbers
     */
    public function __construct(
        private readonly array $scrubbers,
    ) {
    }

    public function scrubRequest(LogRequest $request): LogRequest
    {
        foreach ($this->scrubbers as $scrubber) {
            $request = $scrubber->scrubRequest($request);
        }

        return $request;
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        foreach ($this->scrubbers as $scrubber) {
            $response = $scrubber->scrubResponse($response);
        }

        return $response;
    }
}
