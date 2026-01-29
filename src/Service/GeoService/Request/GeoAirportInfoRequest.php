<?php

declare(strict_types=1);

namespace App\Service\GeoService\Request;

use App\Service\GeoService\Response\GeoAirportInfoResponse;
use App\Service\Provider\Request\ProviderRequestInterface;
use Symfony\Component\Validator\Constraints as Assert;

final class GeoAirportInfoRequest implements ProviderRequestInterface
{
    public function __construct(
        #[Assert\NotBlank]
        protected string $iata,
    ) {
    }

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        return '/api/v1/airport/' . $this->iata;
    }

    public function getTarget(): int
    {
        return self::TARGET_NONE;
    }

    public function getResponseClassName(): string
    {
        return GeoAirportInfoResponse::class;
    }
}
