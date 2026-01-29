<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Request;

use App\Provider\Affirm\Response\AffirmFetchResponse;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AffirmFetchRequest extends AffirmRequest
{
    private function __construct(
        string $publicApiKey,
        string $privateApiKey,
        #[Assert\NotBlank]
        #[JMS\Exclude]
        public string $transactionId,
        #[JMS\Exclude]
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
        ?string $expand = null,
    ): self {
        return new self($publicApiKey, $privateApiKey, $transactionId, $expand);
    }

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        $query = $this->expand ? '?expand=' . $this->expand : '';

        return "/transactions/{$this->transactionId}" . $query;
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return AffirmFetchResponse::class;
    }
}
