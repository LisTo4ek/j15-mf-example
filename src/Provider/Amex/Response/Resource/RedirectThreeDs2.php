<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

final class RedirectThreeDs2
{
    protected ?string $acsUrl = null;

    protected ?string $cReq = null;

    protected ?string $methodUrl = null;

    protected ?string $methodPostData = null;

    public function getAcsUrl(): ?string
    {
        return $this->acsUrl;
    }

    public function getCReq(): ?string
    {
        return $this->cReq;
    }

    public function getMethodUrl(): ?string
    {
        return $this->methodUrl;
    }

    public function getMethodPostData(): ?string
    {
        return $this->methodPostData;
    }
}
