<?php

declare(strict_types=1);

namespace App\Provider\Common\Exception;

use Symfony\Component\Validator\ConstraintViolationListInterface;

class ProviderConstraintViolationException extends ProviderException
{
    public function __construct(
        public readonly ?ConstraintViolationListInterface $errors,
        string $message = 'Validation exception',
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function __toString(): string
    {
        $message = parent::__toString();
        foreach ($this->errors as $error) {
            $message .= "\n" . $error->getMessage() . ': ' . $error->getPropertyPath();
        }

        return $message;
    }

    public function getErrors(): ?ConstraintViolationListInterface
    {
        return $this->errors;
    }
}
