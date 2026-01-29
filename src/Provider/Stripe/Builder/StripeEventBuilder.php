<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Builder;

use App\Provider\Stripe\StripeConfig;
use Psr\Http\Message\RequestInterface;
use Stripe\Event;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class StripeEventBuilder
{
    private const string SIGNATURE_HEADER = 'stripe-signature';

    public function __construct(
        private readonly StripeConfig $config,
    ) {
    }

    /**
     * @throws SignatureVerificationException
     */
    public function build(RequestInterface $request): Event
    {
        $sign = \trim($request->getHeader(self::SIGNATURE_HEADER)[0] ?? '');

        return Webhook::constructEvent(
            $request->getBody()->getContents(),
            $sign,
            $this->config->getEndpointSecret(),
            $this->config->getEventTolerance()
        );
    }
}
