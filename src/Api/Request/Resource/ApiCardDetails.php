<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiCardDetails
{
    #[Assert\NotBlank]
    public ?string $cardholderName = null;

    #[Assert\NotBlank]
    #[Assert\Type(type: ['digit'])]
    #[Assert\Luhn]
    public ?string $cardNumber = null;

    #[OA\Property(description: 'Expiration month: format m', type: 'string', example: '03')]
    #[Assert\NotBlank]
    #[Assert\Type(type: ['digit'])]
    public ?string $cardExpMonth = null;

    #[OA\Property(description: 'Expiration year: format y', type: 'string', example: '25')]
    #[Assert\NotBlank]
    #[Assert\Type(type: ['digit'])]
    public ?string $cardExpYear = null;

    #[Assert\NotBlank]
    #[Assert\Type(type: ['digit'])]
    public ?string $cardSecurityCode = null;
}
