<?php

declare(strict_types=1);

namespace App\Service\IpService\Request;

use App\Service\IpService\Response\IpServiceIpInfoResponse;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final class IpServiceIpInfoRequest extends IpServiceRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[JMS\Exclude]
        private readonly string $ip,
        string $accessKey,
    ) {
        parent::__construct($accessKey);
    }

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        return '/api/' . $this->ip;
    }

    public function getTarget(): int
    {
        return self::TARGET_QUERY;
    }

    public function getResponseClassName(): string
    {
        return IpServiceIpInfoResponse::class;
    }
}
