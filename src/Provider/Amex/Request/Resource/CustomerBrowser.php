<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CustomerBrowser
{
    private function __construct(
        #[Assert\NotBlank]
        protected string $userAgent,
        #[Assert\NotBlank]
        protected string $ipAddress,
        #[JMS\SerializedName('3DSecureChallengeWindowSize')]
        protected ?string $threeDSecureChallengeWindowSize,
        protected ?string $acceptHeaders,
        protected ?int $colorDepth,
        protected ?bool $javaEnabled,
        protected ?string $language,
        protected ?int $screenHeight,
        protected ?int $screenWidth,
        protected ?int $timeZone,
    ) {
    }

    public static function create(
        string $userAgent,
        string $ipAddress,
        ?string $threeDSecureChallengeWindowSize = null,
        ?string $acceptHeaders = null,
        ?int $colorDepth = null,
        ?bool $javaEnabled = null,
        ?string $language = null,
        ?int $screenHeight = null,
        ?int $screenWidth = null,
        ?int $timeZone = null,
    ): self {
        return new self(
            $userAgent,
            $ipAddress,
            $threeDSecureChallengeWindowSize,
            $acceptHeaders,
            $colorDepth,
            $javaEnabled,
            $language,
            $screenHeight,
            $screenWidth,
            $timeZone
        );
    }
}
