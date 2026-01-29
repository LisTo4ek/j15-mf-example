<?php

declare(strict_types=1);

namespace App\Provider\Tp\Request;

use App\Provider\Common\Request\ProviderRequestInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

abstract class TpRequest implements ProviderRequestInterface
{
    #[NotBlank]
    public string $entityId = '';
}
