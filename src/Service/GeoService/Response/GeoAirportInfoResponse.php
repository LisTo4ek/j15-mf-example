<?php

declare(strict_types=1);

namespace App\Service\GeoService\Response;

use App\Service\GeoService\Response\Resource\Location;
use App\Service\Provider\Response\ProviderResponseInterface;
use Symfony\Component\Validator\Constraints as Assert;

final class GeoAirportInfoResponse implements ProviderResponseInterface
{
    #[Assert\NotBlank]
    protected ?string $iata = null;

    protected ?string $metroCode = null;

    protected ?string $type = null;

    protected ?string $name = null;

    protected ?string $municipality = null;

    protected ?string $continent = null;

    #[Assert\NotBlank]
    protected ?string $isoCountry = null;

    #[Assert\NotBlank]
    protected ?string $country = null;

    #[Assert\NotBlank]
    protected ?string $region = null;

    protected ?string $subRegion = null;

    protected ?string $internalRegion = null;

    protected ?string $internalRegionCode = null;

    protected ?string $usState = null;

    protected ?string $coast = null;

    protected ?bool $isCapital = null;

    protected ?int $population = null;

    protected ?string $icao = null;

    #[Assert\Valid]
    protected ?Location $location = null;

    protected ?string $altitude = null;

    protected ?string $timezone = null;

    protected ?string $dst = null;

    protected ?string $tzTimezone = null;

    protected ?int $cangoorooId = null;

    protected ?string $customRegion = null;

    public function getIata(): string
    {
        return $this->iata ?? '';
    }

    public function getMetroCode(): ?string
    {
        return $this->metroCode;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getMunicipality(): ?string
    {
        return $this->municipality;
    }

    public function getContinent(): ?string
    {
        return $this->continent;
    }

    public function getIsoCountry(): string
    {
        return $this->isoCountry ?? '';
    }

    public function getCountry(): string
    {
        return $this->country ?? '';
    }

    public function getRegion(): string
    {
        return $this->region ?? '';
    }

    public function getSubRegion(): ?string
    {
        return $this->subRegion;
    }

    public function getInternalRegion(): ?string
    {
        return $this->internalRegion;
    }

    public function getInternalRegionCode(): ?string
    {
        return $this->internalRegionCode;
    }

    public function getUsState(): ?string
    {
        return $this->usState;
    }

    public function getCoast(): ?string
    {
        return $this->coast;
    }

    public function getIsCapital(): ?bool
    {
        return $this->isCapital;
    }

    public function getPopulation(): ?int
    {
        return $this->population;
    }

    public function getIcao(): string
    {
        return $this->icao ?? '';
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function getAltitude(): ?string
    {
        return $this->altitude;
    }

    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    public function getDst(): ?string
    {
        return $this->dst;
    }

    public function getTzTimezone(): ?string
    {
        return $this->tzTimezone;
    }

    public function getCangoorooId(): ?int
    {
        return $this->cangoorooId;
    }

    public function getCustomRegion(): ?string
    {
        return $this->customRegion;
    }
}
