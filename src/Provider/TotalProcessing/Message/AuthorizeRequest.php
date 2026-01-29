<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

use Omnipay\Common\Exception\InvalidCreditCardException;
use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\Oppwa\Gateway;

class AuthorizeRequest extends AbstractRequest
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
            'paymentType' => 'PA',
            'merchantTransactionId' => $this->getTransactionId(),
            'descriptor' => $this->getDescription(),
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

        $data = \array_merge($data, \array_filter($extra, null));

        $this->buildBankAccount($data);
        $this->buildPaymentMethod($data);
        $this->buildExtraData($data);

        $data = $this->buildCardData($data);

        return $this->buildCustomerBrowser($data);
    }

    /**
     * @return array<string, string>
     *
     * @throws InvalidRequestException
     * @throws InvalidCreditCardException
     */
    protected function getCardData(): array
    {
        $this->getCard()->validate();

        return [
            'paymentBrand' => strtoupper($this->getBrand()),
            'card.holder' => $this->getCard()->getName(),
            'card.number' => $this->getCard()->getNumber(),
            'card.expiryMonth' => $this->getCard()->getExpiryDate('m'),
            'card.expiryYear' => $this->getCard()->getExpiryDate('Y'),
            'card.cvv' => $this->getCard()->getCvv(),
        ];
    }

    protected function getBrand(): string
    {
        $mapper = [
            'mastercard' => 'master',
            'diners_club' => 'diners',
        ];

        if (\array_key_exists($this->getCard()->getBrand(), $mapper)) {
            return $mapper[$this->getCard()->getBrand()];
        }

        return $this->getCard()->getBrand();
    }

    /**
     * @param array<string, string> $data
     *
     * @return array<string, string>
     *
     * @throws InvalidRequestException
     * @throws InvalidCreditCardException
     */
    protected function buildCardData(array $data): array
    {
        return \array_merge($data, $this->getCardData());
    }

    protected function getEndpoint(): string
    {
        if ($this->getIntegrationType() === Gateway::TYPE_SERVER_TO_SERVER) {
            return parent::getEndpoint() . '/payments';
        }

        if ($this->getIntegrationType() === Gateway::TYPE_COPY_AND_PASTE) {
            return parent::getEndpoint() . '/checkouts';
        }

        throw new \LogicException("Unknown integrationType {$this->getIntegrationType()}");
    }

    /**
     * @param array<string, string> $data
     */
    protected function buildPaymentMethod(array &$data): void
    {
        if ($this->getPaymentMethod()) {
            $data['paymentBrand'] = \strtoupper($this->getPaymentMethod());
        }
    }

    /**
     * @param array<string, string> $data
     *
     * @return array<string, string>
     */
    protected function buildCustomerBrowser(array $data): array
    {
        if ($this->getCustomerBrowser()) {
            $browserData = [
                'customer.browser.acceptHeader' => $this->getAcceptHeader(),
                'customer.browser.screenColorDepth' => $this->getScreenColorDepth(),
                'customer.browser.javaEnabled' => $this->getJavaEnabled(),
                'customer.browser.javascriptEnabled' => $this->getJavascriptEnabled(),
                'customer.browser.language' => $this->getLanguage(),
                'customer.browser.screenHeight' => $this->getScreenHeight(),
                'customer.browser.screenWidth' => $this->getScreenWidth(),
                'customer.browser.timezone' => $this->getTimezone(),
                'customer.browser.challengeWindow' => $this->getChallengeWindow(),
                'customer.browser.userAgent' => $this->getUserAgent(),
            ];

            $data = \array_merge($data, $browserData);
        }

        return $data;
    }

    private function getAcceptHeader(): ?string
    {
        return isset($this->getCustomerBrowser()['acceptHeader'])
            ? $this->getCustomerBrowser()['acceptHeader']
            : null;
    }

    private function getScreenColorDepth(): ?int
    {
        return isset($this->getCustomerBrowser()['screenColorDepth'])
            ? (int) $this->getCustomerBrowser()['screenColorDepth']
            : null;
    }

    private function getJavaEnabled(): ?bool
    {
        return isset($this->getCustomerBrowser()['javaEnabled'])
            ? (bool) $this->getCustomerBrowser()['javaEnabled']
            : null;
    }

    private function getJavascriptEnabled(): ?bool
    {
        return isset($this->getCustomerBrowser()['javascriptEnabled'])
            ? (bool) $this->getCustomerBrowser()['javascriptEnabled']
            : null;
    }

    private function getLanguage(): ?string
    {
        return $this->getCustomerBrowser()['language'] ?? null;
    }

    private function getScreenHeight(): ?int
    {
        return isset($this->getCustomerBrowser()['screenHeight'])
            ? (int) $this->getCustomerBrowser()['screenHeight']
            : null;
    }

    private function getScreenWidth(): ?int
    {
        return isset($this->getCustomerBrowser()['screenWidth'])
            ? (int) $this->getCustomerBrowser()['screenWidth']
            : null;
    }

    private function getTimezone(): ?int
    {
        return isset($this->getCustomerBrowser()['timezone'])
            ? (int) $this->getCustomerBrowser()['timezone']
            : null;
    }

    private function getChallengeWindow(): ?int
    {
        return isset($this->getCustomerBrowser()['challengeWindow'])
            ? (int) $this->getCustomerBrowser()['challengeWindow']
            : null;
    }

    private function getUserAgent(): ?string
    {
        return $this->getCustomerBrowser()['userAgent'] ?? null;
    }

    /**
     * @param array<string, string> $data
     */
    private function buildBankAccount(array &$data): void
    {
        if ($this->getBankAccount()) {
            foreach ($this->getBankAccount() as $key => $value) {
                $data['bankAccount.' . $key] = (string) $value;
            }
        }
    }

    /**
     * @param array<string, string> $data
     */
    private function buildExtraData(array &$data): void
    {
        $data['threeDSecure.challengeIndicator'] = $this->getChallengeIndicator();
    }
}
