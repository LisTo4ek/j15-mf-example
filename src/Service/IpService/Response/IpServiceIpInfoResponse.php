<?php

declare(strict_types=1);

namespace App\Service\IpService\Response;

use App\Service\Provider\Response\ProviderResponseInterface;
use Symfony\Component\Validator\Constraints as Assert;

final class IpServiceIpInfoResponse implements ProviderResponseInterface
{
    #[Assert\NotBlank]
    protected ?string $ip = null;

    protected ?string $hostname = null;

    protected ?string $type = null;

    protected ?string $continentCode = null;

    protected ?string $continentName = null;

    protected ?string $countryCode = null;

    protected ?string $countryName = null;

    public function getIp(): string
    {
        return $this->ip;
    }

    public function getHostname(): ?string
    {
        return $this->hostname;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getContinentCode(): ?string
    {
        return $this->continentCode;
    }

    public function getContinentName(): ?string
    {
        return $this->continentName;
    }

    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    public function getCountryName(): ?string
    {
        return $this->countryName;
    }
}
