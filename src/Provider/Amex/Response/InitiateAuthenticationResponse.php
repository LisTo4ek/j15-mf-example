<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response;

use App\Provider\Amex\Response\Resource\InitiateAuthentication;
use Symfony\Component\Validator\Constraints as Assert;

class InitiateAuthenticationResponse extends AmexPaymentResponse
{
    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?InitiateAuthentication $authentication = null;

    public function getAuthentication(): ?InitiateAuthentication
    {
        return $this->authentication;
    }
}
