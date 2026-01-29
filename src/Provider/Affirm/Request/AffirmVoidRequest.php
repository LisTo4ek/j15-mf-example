<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Request;

use App\Provider\Affirm\Response\AffirmVoidResponse;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AffirmVoidRequest extends AffirmRequest
{
    private function __construct(
        string $publicApiKey,
        string $privateApiKey,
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
        string $transactionId,
    ): self {
        return new self($publicApiKey, $privateApiKey, $transactionId);
    }

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    public function getUri(): string
    {
        return "/transactions/{$this->transactionId}/void";
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return AffirmVoidResponse::class;
    }
}
