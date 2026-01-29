<?php

declare(strict_types=1);

namespace App\Webhook\Request;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ConfirmVerificationRequest
{
    #[OA\Property(description: 'Confirmation amount.')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    #[Assert\Positive]
    public ?int $amount = null;
}
