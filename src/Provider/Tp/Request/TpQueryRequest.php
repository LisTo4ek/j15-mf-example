<?php

declare(strict_types=1);

namespace App\Provider\Tp\Request;

use App\Provider\Tp\Response\TpQueryResponse;
use Symfony\Component\Validator\Constraints\NotBlank;

class TpQueryRequest extends TpRequest
{
    #[NotBlank]
    public string $merchantTransactionId = '';

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        return 'query';
    }

    public function getTarget(): int
    {
        return self::TARGET_QUERY;
    }

    public function getResponseClassName(): string
    {
        return TpQueryResponse::class;
    }
}
