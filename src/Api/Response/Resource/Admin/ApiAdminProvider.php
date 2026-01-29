<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use JMS\Serializer\Annotation as JMS;

readonly class ApiAdminProvider
{
    /**
     * @param array<string, bool> $supports
     */
    public function __construct(
        public string $code,
        public string $name,
        public bool $active,
        #[JMS\Type('array<string, bool>')]
        public array $supports,
    ) {
    }
}
