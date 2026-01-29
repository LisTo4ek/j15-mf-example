<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Request;

use App\Provider\Affirm\Response\AffirmAuthorizeResponse;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AffirmAuthorizeRequest extends AffirmRequest
{
    private function __construct(
        string $publicApiKey,
        string $privateApiKey,
        #[Assert\NotBlank]
        public string $transactionId,
        public string $orderId,
        public string $referenceId,
        public ?string $checkoutToken,
        public ?string $expand,
    ) {
        parent::__construct(
            publicApiKey: $publicApiKey,
            privateApiKey: $privateApiKey,
        );
    }

    public static function create(
        string $publicApiKey,
        string $privateApiKey,
        string $transactionId,
        string $orderId,
        string $referenceId,
        ?string $checkoutToken = null,
        ?string $expand = null,
    ): self {
        return new self(
            publicApiKey: $publicApiKey,
            privateApiKey: $privateApiKey,
            transactionId: $transactionId,
            orderId: $orderId,
            referenceId: $referenceId,
            checkoutToken: $checkoutToken,
            expand: $expand,
        );
    }

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    public function getUri(): string
    {
        return '/transactions';
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return AffirmAuthorizeResponse::class;
    }
}
