<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

final class Card
{
    protected string $brand = '';

    protected string $fundingMethod = '';

    #[Assert\NotBlank]
    protected string $number = '';

    protected string $scheme = '';
}
