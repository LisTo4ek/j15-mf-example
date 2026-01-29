<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

class PurchaseRequest extends AuthorizeRequest
{
    /**
     * @return array<string, string>
     *
     * @throws \Omnipay\Common\Exception\InvalidCreditCardException
     * @throws \Omnipay\Common\Exception\InvalidRequestException
     */
    public function getData(): array
    {
        $data = parent::getData();

        $data['paymentType'] = 'DB';

        return $data;
    }
}
