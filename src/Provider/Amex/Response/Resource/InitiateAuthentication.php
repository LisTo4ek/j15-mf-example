<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final class InitiateAuthentication
{
    #[Assert\Valid]
    #[JMS\SerializedName('3ds2')]
    protected ?ThreeDs2 $threeDs2 = null;

    #[Assert\Valid]
    #[JMS\SerializedName('3ds1')]
    protected ?ThreeDs1 $threeDs1 = null;

    protected string $acceptVersions = '';

    protected string $channel = '';

    protected string $purpose = '';

    #[Assert\Valid]
    protected ?Redirect $redirect = null;

    protected string $version = '';

    public function getThreeDs2(): ?ThreeDs2
    {
        return $this->threeDs2;
    }

    public function getThreeDs1(): ?ThreeDs1
    {
        return $this->threeDs1;
    }

    public function getAcceptVersions(): string
    {
        return $this->acceptVersions;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getPurpose(): string
    {
        return $this->purpose;
    }

    public function getRedirect(): ?Redirect
    {
        return $this->redirect;
    }

    public function getVersion(): string
    {
        return $this->version;
    }
}
