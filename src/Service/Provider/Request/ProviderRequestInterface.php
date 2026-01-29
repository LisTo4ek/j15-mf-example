<?php

declare(strict_types=1);

namespace App\Service\Provider\Request;

interface ProviderRequestInterface
{
    public const int TARGET_NONE = 0;
    public const int TARGET_QUERY = 1;
    public const int TARGET_BODY = 2;

    public const string METHOD_GET = 'GET';
    public const string METHOD_POST = 'POST';
    public const string METHOD_PATCH = 'PATCH';
    public const string METHOD_PUT = 'PUT';
    public const string METHOD_DELETE = 'DELETE';
    public const string METHOD_SEARCH = 'SEARCH';

    public function getMethod(): string;

    public function getUri(): string;

    public function getTarget(): int;

    /**
     * @return class-string
     */
    public function getResponseClassName(): string;
}
