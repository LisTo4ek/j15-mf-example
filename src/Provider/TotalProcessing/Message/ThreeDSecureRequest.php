<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Common\Exception\InvalidCreditCardException;
use Omnipay\Common\Exception\InvalidRequestException;

class ThreeDSecureRequest extends AuthorizeRequest
{
    use ParametersTrait;

    /**
     * @return array<string, string>
     *
     * @throws InvalidRequestException
     * @throws InvalidCreditCardException
     */
    public function getData(): array
    {
        $this->validate('amount', 'currency');

        $data = [
            'amount' => $this->getAmount(),
            'currency' => $this->getCurrency(),
            'merchantTransactionId' => $this->getTransactionId(),
            'shopperResultUrl' => $this->getReturnUrl(),
            'notificationUrl' => $this->getNotifyUrl(),
            'customer.ip' => $this->getClientIp(),
        ];

        $extra = [
            'customer.givenName' => $this->getCustomerGivenName(),
            'customer.surname' => $this->getCustomerSurname(),
            'customer.email' => $this->getCustomerEmail(),
            'billing.country' => $this->getBillingCountry(),
            'billing.city' => $this->getBillingCity(),
            'billing.state' => $this->getBillingState(),
            'billing.postcode' => $this->getBillingPostCode(),
            'billing.street1' => $this->getBillingStreet(),
        ];

        $data = \array_merge($data, \array_filter($extra));

        $this->buildPaymentMethod($data);

        $data = $this->buildCardData($data);

        return $this->buildCustomerBrowser($data);
    }

    protected function getEndpoint(): string
    {
        $base = $this->getTestMode() ? $this->testEndpoint : $this->liveEndpoint;

        return $base . '/' . self::API_VERSION . '/threeDSecure';
    }
}
