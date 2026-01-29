<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use App\HealthCheck\Dto\CheckDto;
use App\Service\Aws\Kms\KmsService;

class AwsKmsCheck implements CheckInterface
{
    private const string NAME = 'aws:kms';
    private const string TEST_KEY = 'check_test_key';

    public function __construct(
        private readonly KmsService $kmsService
    ) {
    }

    public function check(): CheckDto
    {
        try {
            $encrypted = $this->kmsService->encrypt(self::TEST_KEY);
            $decrypted = $encrypted ? $this->kmsService->decrypt($encrypted) : null;
            if ($decrypted !== self::TEST_KEY) {
                return new CheckDto(self::NAME, false, 'values are not equal');
            }
        } catch (\Throwable $e) {
            return new CheckDto(self::NAME, false, 'Error: ' . $e->getMessage());
        }

        return new CheckDto(self::NAME, true, 'ok');
    }
}
