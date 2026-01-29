<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class Result
{
    #[Assert\NotBlank]
    protected string $code = '';

    #[Assert\NotBlank]
    protected string $description = '';

    public function getCode(): string
    {
        return $this->code;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
