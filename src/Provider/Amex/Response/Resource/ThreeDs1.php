<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

final class ThreeDs1
{
    protected string $veResEnrolled = '';

    public function getVeResEnrolled(): string
    {
        return $this->veResEnrolled;
    }
}
