<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Message\PaymentIntent;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\Stripe\Message\PaymentIntents\AbstractRequest;

final class RefundRequest extends AbstractRequest
{
    /**
     * @return array<string, mixed>
     *
     * @throws InvalidRequestException
     */
    public function getData(): array
    {
        $this->validate('paymentIntentReference', 'amount');

        $data = [];
        $data['payment_intent'] = $this->getPaymentIntentReference();
        $data['amount'] = $this->getAmountInteger();

        return $data;
    }

    public function getEndpoint(): string
    {
        return $this->endpoint . '/refunds';
    }
}
