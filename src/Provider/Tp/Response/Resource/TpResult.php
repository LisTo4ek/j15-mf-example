<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class TpResult
{
    #[Assert\NotBlank]
    public ?string $code = null;

    public ?string $description = null;

    /** @var array<TpParameterError>|null */
    #[JMS\Type('array<' . TpParameterError::class . '>')]
    public ?array $parameterErrors = null;
}
