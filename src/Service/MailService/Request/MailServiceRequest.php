<?php

declare(strict_types=1);

namespace App\Service\MailService\Request;

use App\Service\Provider\Request\ProviderRequestHeadersInterface;
use App\Service\Provider\Request\ProviderRequestInterface;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class MailServiceRequest implements ProviderRequestInterface, ProviderRequestHeadersInterface
{
    public function __construct(
        #[Assert\NotBlank]
        #[JMS\Exclude]
        protected string $accessKey,
    ) {
    }

    public function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->accessKey,
        ];
    }
}
