<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

final class Redirect
{
    protected ?CustomizedHtml $customizedHtml = null;

    protected string $html = '';

    public function getHtml(): string
    {
        return $this->html;
    }

    public function getCustomizedHtml(): ?CustomizedHtml
    {
        return $this->customizedHtml;
    }
}
