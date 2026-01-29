<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Oppwa\Message\AbstractRequest as OppwaAbstractRequest;

abstract class AbstractRequest extends OppwaAbstractRequest
{
    // Test
    /** @var string */
    protected $testEndpoint = 'https://eu-test.oppwa.com';

    // Live
    /** @var string */
    protected $liveEndpoint = 'https://eu-prod.oppwa.com';
}
