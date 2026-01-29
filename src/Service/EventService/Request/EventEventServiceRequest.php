<?php

declare(strict_types=1);

namespace App\Service\EventService\Request;

abstract class EventEventServiceRequest extends EventServiceRequest
{
    private const PATH = '/api/v1/events';

    protected function __construct(
        protected readonly string $name,
        protected readonly object $data,
        string $url,
    ) {
        parent::__construct(trim($url, '/') . self::PATH, 'POST');
    }
}
