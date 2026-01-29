<?php

declare(strict_types=1);

namespace App\Service\IpService\Log\Scrub;

use App\Domain\Helper\Url;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Scrub\ScrubberInterface;

class AuthorizationHeaderScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request->withUrl(
            $this->scrubUrl($request->url)
        );
    }

    public function scrubResponse(LogResponse $response): LogResponse
    {
        return $response;
    }

    private function scrubUrl(string $url): string
    {
        return Url::replaceQueryParam($url, 'access_key', '***');
    }
}
