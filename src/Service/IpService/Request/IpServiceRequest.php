<?php

declare(strict_types=1);

namespace App\Service\IpService\Request;

use App\Service\Provider\Request\ProviderRequestInterface;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class IpServiceRequest implements ProviderRequestInterface
{
    public function __construct(
        #[Assert\NotBlank]
        #[JMS\SerializedName('access_key')]
        protected string $accessKey,
    ) {
    }
}
