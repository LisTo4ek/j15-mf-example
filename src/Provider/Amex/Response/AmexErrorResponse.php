<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response;

use App\Provider\Amex\Response\Resource\AmexError;
use Symfony\Component\Validator\Constraints as Assert;

class AmexErrorResponse extends AmexResponse
{
    #[Assert\NotBlank]
    protected ?AmexError $error = null;

    public function getError(): ?AmexError
    {
        return $this->error;
    }
}
