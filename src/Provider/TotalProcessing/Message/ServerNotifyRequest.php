<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Common\Message\NotificationInterface;

class ServerNotifyRequest extends AbstractRequest implements NotificationInterface
{
    protected mixed $data;

    public function getTransactionReference(): string
    {
        $data = \explode('/', $this->getDataItem('resourcePath'));

        return \end($data) ?: '';
    }

    public function getTransactionStatus(): string
    {
        return '';
    }

    public function getMessage(): string
    {
        return '';
    }

    /**
     * @return array<string, string>
     */
    public function getData(): array
    {
        if (!isset($this->data)) {
            $this->data = $this->httpRequest->query->all();
        }

        return $this->data;
    }

    protected function getDataItem(string $name): string
    {
        $this->getData();

        return $this->data[$name] ?? '';
    }
}
