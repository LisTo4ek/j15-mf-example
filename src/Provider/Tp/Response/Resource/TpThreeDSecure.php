<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class TpThreeDSecure
{
    #[Assert\NotBlank]
    public ?string $eci = null;
}
