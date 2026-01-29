<?php

declare(strict_types=1);

namespace App\Service\EventService\Factory;

use App\Service\EventService\Exception\EventServiceBadRequestException;
use App\Service\Http\Exception\BadRequestHttpException;
use App\Service\Http\Factory\BaseRequestFactory;
use App\Service\Http\Request\HttpRequest;
use Psr\Http\Message\RequestInterface;

class RequestFactory extends BaseRequestFactory
{
    /**
     * @throws EventServiceBadRequestException
     */
    public function createRequest(HttpRequest $request): RequestInterface
    {
        try {
            return parent::createRequest($request);
        } catch (BadRequestHttpException $e) {
            throw new EventServiceBadRequestException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
