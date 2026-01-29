<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class Risk
{
    #[Assert\PositiveOrZero]
    protected int $score = -1;

    public function getScore(): int
    {
        return $this->score;
    }
}
