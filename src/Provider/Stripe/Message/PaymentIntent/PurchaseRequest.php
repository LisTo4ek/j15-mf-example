<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Message\PaymentIntent;

class PurchaseRequest extends AuthorizeRequest
{
    /**
     * @return array<string, string>
     */
    public function getData(): array
    {
        $data = parent::getData();
        $data['capture_method'] = 'automatic';

        return $data;
    }
}
