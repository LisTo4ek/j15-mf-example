<?php

declare(strict_types=1);

namespace App\Domain\Helper;

abstract class Url
{
    public static function replaceQueryParam(string $url, string $param, mixed $newValue): string
    {
        if ($url === '') {
            return $url;
        }

        $urlParts = \parse_url($url);

        \parse_str($urlParts['query'] ?? '', $queryParams);

        if (isset($queryParams[$param])) {
            $queryParams[$param] = $newValue;
        }

        return \sprintf(
            '%s%s%s%s%s',
            $urlParts['scheme'] ?? false ? $urlParts['scheme'] . '://' : '',
            $urlParts['host'] ?? '',
            $urlParts['port'] ?? false ? ':' . $urlParts['port'] : '',
            $urlParts['path'] ?? '',
            $queryParams ? '?' . \http_build_query($queryParams) : ''
        );
    }
}
