<?php

declare(strict_types=1);

namespace App\Service\EventService\Factory;

use App\Service\EventService\Exception\EventServiceBadResponseException;
use App\Service\Http\Exception\BadResponseHttpException;
use App\Service\Http\Factory\BaseResponseFactory;
use App\Service\Http\Request\HttpRequest;
use App\Service\Http\Response\HttpResponse;
use Psr\Http\Message\ResponseInterface;

class ResponseFactory extends BaseResponseFactory
{
    /**
     * @throws EventServiceBadResponseException
     */
    public function createResponse(HttpRequest $request, ResponseInterface $response): HttpResponse
    {
        try {
            return parent::createResponse($request, $response);
        } catch (BadResponseHttpException $e) {
            throw new EventServiceBadResponseException($e->getMessage());
        }
    }
}
