<?php

declare(strict_types=1);

namespace App\Api\Request;

use Symfony\Component\Validator\Constraints as Assert;

class ApiChargeCaptureRequest extends ApiRequest
{
    #[Assert\Type(type: 'integer')]
    #[Assert\Positive]
    public ?int $amount = null;
}
