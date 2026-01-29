<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Response;

use Symfony\Component\Validator\Constraints as Assert;

class AffirmErrorResponse extends AffirmResponse
{
    #[Assert\Positive]
    protected int $statusCode = -1;

    #[Assert\NotBlank]
    protected string $message = '';

    #[Assert\NotBlank]
    protected string $type = '';

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
