<?php

declare(strict_types=1);

namespace App\Service\Link;

abstract class UrlGeneratorHelper
{
    /**
     * @param array<string, mixed> $parameters
     */
    public static function addParameters(string $url, array $parameters): string
    {
        $queryString = \parse_url($url, PHP_URL_QUERY) ?? '';
        $fragmentString = \parse_url($url, PHP_URL_FRAGMENT) ?? '';

        \parse_str($queryString, $queryParameters);

        $parameters = \array_merge($queryParameters, $parameters);

        if (empty($parameters)) {
            return $url;
        }

        $url = self::clearInputUrl($url);
        $url = self::buildParameters($url, $parameters);

        return self::buildFragment($url, $fragmentString);
    }

    public static function forceHttps(string $url): string
    {
        return \str_replace('http://', 'https://', $url);
    }

    private static function clearInputUrl(string $url): string
    {
        if (\str_contains($url, '#')) {
            $url = \substr($url, 0, \strpos($url, '#'));
        }

        if (\str_contains($url, '?')) {
            $url = \substr($url, 0, \strpos($url, '?'));
        }

        return $url;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private static function buildParameters(string $url, array $parameters): string
    {
        return \sprintf(
            '%s?%s',
            $url,
            \http_build_query($parameters)
        );
    }

    private static function buildFragment(string $url, string $fragmentString): string
    {
        if (!empty($fragmentString)) {
            return \sprintf(
                '%s#%s',
                $url,
                $fragmentString
            );
        }

        return $url;
    }
}
