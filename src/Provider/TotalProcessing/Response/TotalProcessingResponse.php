<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response;

use App\Provider\Common\Response\ProviderResponse;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class TotalProcessingResponse extends ProviderResponse
{
    #[Assert\NotBlank]
    protected string $buildNumber = '';

    #[JMS\Type("DateTimeImmutable<'Y-m-d H:i:sO'>")]
    #[Assert\NotBlank]
    protected ?\DateTimeImmutable $timestamp = null;

    #[Assert\NotBlank]
    protected string $ndc = '';

    public function getBuildNumber(): string
    {
        return $this->buildNumber;
    }

    public function getTimestamp(): ?\DateTimeImmutable
    {
        return $this->timestamp;
    }

    public function getNdc(): string
    {
        return $this->ndc;
    }
}
