<?php

declare(strict_types=1);

namespace App\Api\Exception;

use Symfony\Component\HttpFoundation\Response;

class ApiUnprocessableEntityException extends ApiException
{
    /** @var int */
    protected $code = Response::HTTP_UNPROCESSABLE_ENTITY;

    /** @var string */
    protected $message = 'Unprocessable entity.';
}
