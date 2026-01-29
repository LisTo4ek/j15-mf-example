<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Common\Exception\InvalidRequestException;

class VoidRequest extends AbstractRequest
{
    /**
     * @return array<string, string>
     *
     * @throws InvalidRequestException
     */
    public function getData(): array
    {
        $this->validate('transactionReference');

        return [
            'paymentType' => 'RV',
        ];
    }

    protected function getEndpoint(): string
    {
        return parent::getEndpoint() . '/payments/' . $this->getTransactionReference();
    }
}
