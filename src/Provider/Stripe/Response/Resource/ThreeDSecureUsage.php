<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class ThreeDSecureUsage
{
    #[Assert\NotNull]
    protected ?bool $supported = null;

    public function getSupported(): bool
    {
        return $this->supported;
    }
}
