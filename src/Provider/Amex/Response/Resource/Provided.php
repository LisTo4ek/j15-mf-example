<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

final class Provided
{
    #[Assert\Valid]
    protected ?Card $card = null;

    public function getCard(): ?Card
    {
        return $this->card;
    }
}
