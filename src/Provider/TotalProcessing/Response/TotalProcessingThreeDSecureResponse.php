<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response;

use App\Provider\TotalProcessing\Response\Resource\ThreeDSecure;
use Symfony\Component\Validator\Constraints as Assert;

class TotalProcessingThreeDSecureResponse extends TotalProcessingResponse
{
    #[Assert\Valid]
    #[Assert\NotNull]
    protected ?ThreeDSecure $threeDSecure = null;

    public function getThreeDSecure(): ThreeDSecure
    {
        return $this->threeDSecure;
    }
}
