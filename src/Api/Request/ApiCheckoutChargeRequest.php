<?php

declare(strict_types=1);

namespace App\Api\Request;

use JMS\Serializer\Annotation as JMS;

class ApiCheckoutChargeRequest extends ApiRequest
{
    #[JMS\Type('bool')]
    public bool $auto = false;

    public ?string $returnUrl = null;

    public ?string $validationProvider = null;
}
