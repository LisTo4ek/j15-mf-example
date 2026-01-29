<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Request;

use App\Provider\Yapily\Response\YapilyCheckStatusResponse;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final class YapilyCheckStatusRequest extends YapilyRequest
{
    private function __construct(
        #[JMS\Exclude]
        #[Assert\NotBlank]
        private readonly string $paymentRequestId,
        string $applicationUserId,
        string $applicationSecret,
    ) {
        parent::__construct($applicationUserId, $applicationSecret);
    }

    public static function create(
        string $paymentRequestId,
        string $applicationUserId,
        string $applicationSecret,
    ): self {
        return new self(
            paymentRequestId: $paymentRequestId,
            applicationUserId: $applicationUserId,
            applicationSecret: $applicationSecret,
        );
    }

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        return '/hosted/payment-requests/' . $this->paymentRequestId;
    }

    public function getTarget(): int
    {
        return self::TARGET_NONE;
    }

    public function getResponseClassName(): string
    {
        return YapilyCheckStatusResponse::class;
    }
}
