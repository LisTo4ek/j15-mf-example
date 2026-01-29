<?php

declare(strict_types=1);

namespace App\Service\Log\Scrub;

use App\Domain\Helper\Url;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;

class AuthorizationUrlAndBodyScrubber implements ScrubberInterface
{
    public function scrubRequest(LogRequest $request): LogRequest
    {
        return $request
            ->withUrl($this->scrubUrl($request->url))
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
                '/("owner_id":\s*)"([a-z0-9]+)"/i',
                '/("access_token":\s*)"([a-z0-9]+)"/i',
                '/("accessToken":\s*)"([a-z0-9]+)"/i',
                '/("client_id":\s*)"([a-z0-9]+)"/i',
                '/("clientId":\s*)"([a-z0-9]+)"/i',
                '/("client_secret":\s*)"([a-z0-9_]+)"/i',
                '/("clientSecret":\s*)"([a-z0-9_]+)"/i',
                '/("clients":\s*\{).*?(})/i',
                '/(&?_?user_?name(%5B.*?%5D)?=)([^"&]+)/i',
                '/(&?(user)?_password(%5B.*?%5D)?=)([^"&]+)/i',
                '/(&?access_token=)([^"&]+)/i',
                '/(&?client_secret=)([^"&]+)/i',
            ],
            [
                '$1"***"',
                '$1"***"',
                '$1"***"',
                '$1"***"',
                '$1"***"',
                '$1"***"',
                '$1"***"',
                '$1"hidden": "***"$2',
                '$1---',
                '$1---',
                '$1---',
                '$1---',
            ],
            $body
        );
    }

    private function scrubUrl(string $url): string
    {
        return Url::replaceQueryParam($url, 'access_token', '---');
    }
}
