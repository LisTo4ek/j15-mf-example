<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Request;

use App\Provider\Affirm\Response\AffirmCaptureResponse;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AffirmCaptureRequest extends AffirmRequest
{
    private function __construct(
        string $publicApiKey,
        string $privateApiKey,
        protected string $orderId,
        #[Assert\NotBlank]
        #[JMS\Exclude]
        protected string $transactionId,
    ) {
        parent::__construct(
            publicApiKey: $publicApiKey,
            privateApiKey: $privateApiKey,
        );
    }

    public static function create(
        string $publicApiKey,
        string $privateApiKey,
        string $orderId,
        string $transactionId,
    ): self {
        return new self($publicApiKey, $privateApiKey, $orderId, $transactionId);
    }

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    public function getUri(): string
    {
        return "/transactions/{$this->transactionId}/capture";
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return AffirmCaptureResponse::class;
    }
}
