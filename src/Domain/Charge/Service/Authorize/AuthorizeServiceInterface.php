<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize;

use App\Domain\Dto\AuthorizeResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;

interface AuthorizeServiceInterface
{
    public function hasSupport(CheckoutCharge $charge, Provider $provider): bool;

    public function authorize(CheckoutCharge $charge): AuthorizeResultDto;
}
