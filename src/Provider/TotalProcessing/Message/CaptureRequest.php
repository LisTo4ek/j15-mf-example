<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Common\Exception\InvalidRequestException;

class CaptureRequest extends AbstractRequest
{
    /**
     * @return array<string, string>
     *
     * @throws InvalidRequestException
     */
    public function getData(): array
    {
        $this->validate('transactionReference', 'amount', 'currency');

        return [
            'paymentType' => 'CP',
            'amount' => $this->getAmount(),
            'currency' => $this->getCurrency(),
        ];
    }

    protected function getEndpoint(): string
    {
        return parent::getEndpoint() . '/payments/' . $this->getTransactionReference();
    }
}
