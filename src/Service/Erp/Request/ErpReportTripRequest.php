<?php

declare(strict_types=1);

namespace App\Service\Erp\Request;

use App\Service\Erp\Response\ErpReportTripResponse;
use JMS\Serializer\Annotation as JMS;

final class ErpReportTripRequest extends ErpRequest
{
    /**
     * @param array<string, mixed> $filter
     */
    private function __construct(
        #[JMS\Type('array')]
        public readonly array $filter,
        ?string $accessToken,
    ) {
        parent::__construct($accessToken);
    }

    public static function create(
        string $tripId,
        ?string $accessToken,
    ): self {
        return new self(['uid' => $tripId], $accessToken);
    }

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        return '/v3/reports/trips';
    }

    public function getTarget(): int
    {
        return self::TARGET_QUERY;
    }

    public function getResponseClassName(): string
    {
        return ErpReportTripResponse::class;
    }
}
