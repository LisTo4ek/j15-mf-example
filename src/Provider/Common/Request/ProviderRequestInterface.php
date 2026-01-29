<?php

declare(strict_types=1);

namespace App\Provider\Common\Request;

interface ProviderRequestInterface
{
    public const TARGET_NONE = 0;
    public const TARGET_QUERY = 1;
    public const TARGET_BODY = 2;

    public const METHOD_GET = 'GET';
    public const METHOD_POST = 'POST';
    public const METHOD_PATCH = 'PATCH';
    public const METHOD_PUT = 'PUT';
    public const METHOD_DELETE = 'DELETE';

    public function getMethod(): string;

    public function getUri(): string;

    public function getTarget(): int;

    public function getResponseClassName(): string;
}
