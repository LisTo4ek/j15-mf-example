<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\Oppwa\Gateway;

class FetchTransactionRequest extends AbstractRequest
{
    /**
     * @return array<string>
     *
     * @throws InvalidRequestException
     */
    public function getData(): array
    {
        $this->validate('transactionReference');

        return [];
    }

    protected function getHttpMethod(): string
    {
        return 'GET';
    }

    protected function getEndpoint(): string
    {
        if ($this->getIntegrationType() === Gateway::TYPE_SERVER_TO_SERVER) {
            return parent::getEndpoint() . '/payments/' . $this->getTransactionReference();
        }

        if ($this->getIntegrationType() === Gateway::TYPE_COPY_AND_PASTE) {
            return parent::getEndpoint() . '/checkouts/' . $this->getTransactionReference() . '/payment';
        }

        throw new \LogicException('Unknown integrationType ' . $this->getIntegrationType());
    }
}
