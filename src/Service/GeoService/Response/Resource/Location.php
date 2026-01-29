<?php

declare(strict_types=1);

namespace App\Service\GeoService\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

final class Location
{
    #[Assert\Type('numeric')]
    protected ?string $lat = null;

    #[Assert\Type('numeric')]
    protected ?string $lon = null;

    public function getLat(): float
    {
        return (float) $this->lat;
    }

    public function getLon(): float
    {
        return (float) $this->lon;
    }
}
