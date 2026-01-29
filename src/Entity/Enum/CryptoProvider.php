<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CryptoProvider: string
{
    case PLAIN = 'plain';
    case AWS_KMS = 'aws_kms';

    public function isPlain(): bool
    {
        return $this === self::PLAIN;
    }

    public function isAwsKms(): bool
    {
        return $this === self::AWS_KMS;
    }
}
