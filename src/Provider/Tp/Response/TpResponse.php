<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response;

use App\Provider\Common\Response\ProviderResponseInterface;
use App\Provider\Tp\Response\Resource\TpResult;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class TpResponse implements ProviderResponseInterface
{
    #[Assert\NotBlank]
    #[Assert\Valid]
    public ?TpResult $result = null;

    #[Assert\NotBlank]
    public ?string $buildNumber = null;

    #[Assert\NotBlank]
    public ?string $ndc = null;

    #[JMS\Type("DateTimeImmutable<'Y-m-d H:i:sO'>")]
    #[Assert\NotBlank]
    public ?\DateTimeImmutable $timestamp = null;
}
