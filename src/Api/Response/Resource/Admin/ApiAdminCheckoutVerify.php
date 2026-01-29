<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use OpenApi\Attributes as OA;

final readonly class ApiAdminCheckoutVerify
{
    private function __construct(
        public string $contentId,
        #[OA\Property(description: 'Url for confirm verification.')]
        public string $verificationUrl
    ) {
    }

    public static function create(
        string $contentId,
        string $verificationUrl,
    ): self {
        return new self($contentId, $verificationUrl);
    }
}
