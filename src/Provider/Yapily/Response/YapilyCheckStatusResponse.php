<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Response;

use App\Provider\Yapily\Resource\ResponseData;
use App\Provider\Yapily\Resource\ResponseMeta;
use Symfony\Component\Validator\Constraints as Assert;

final class YapilyCheckStatusResponse extends YapilyResponse
{
    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?ResponseMeta $meta = null;

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?ResponseData $data = null;

    public function getMeta(): ResponseMeta
    {
        return $this->meta;
    }

    public function getData(): ResponseData
    {
        return $this->data;
    }
}
