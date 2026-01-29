<?php

declare(strict_types=1);

namespace App\Service\Cache\Exception;

use Psr\Cache\CacheException as PsrCacheException;

class CacheException extends \Exception implements PsrCacheException
{
}
