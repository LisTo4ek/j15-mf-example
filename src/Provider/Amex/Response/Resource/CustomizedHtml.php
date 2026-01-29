<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use JMS\Serializer\Annotation as JMS;

final class CustomizedHtml
{
    #[JMS\SerializedName('3ds2')]
    protected ?RedirectThreeDs2 $threeDs2 = null;

    public function getThreeDs2(): ?RedirectThreeDs2
    {
        return $this->threeDs2;
    }
}
