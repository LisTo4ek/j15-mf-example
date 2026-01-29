<?php

declare(strict_types=1);

namespace App\Service\EventService\Response;

use App\Service\Http\Response\HttpResponse;

abstract class EventServiceResponse extends HttpResponse
{
    public static function getErrorResponseClassName(): string
    {
        return EventServiceErrorResponse::class;
    }
}
