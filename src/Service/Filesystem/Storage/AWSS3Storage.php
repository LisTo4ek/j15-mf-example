<?php

declare(strict_types=1);

namespace App\Service\Filesystem\Storage;

readonly class AWSS3Storage extends AbstractStorage
{
    private const string NAME = 'awsS3';

    public function getName(): string
    {
        return self::NAME;
    }
}
