<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Message;

trait ParametersTrait
{
    public function getBankAccount(): mixed
    {
        return $this->getParameter('bankAccount');
    }

    public function setBankAccount(mixed $data): self
    {
        return $this->setParameter('bankAccount', $data);
    }

    public function getCustomerGivenName(): mixed
    {
        return $this->getParameter('customerGivenName');
    }

    public function setCustomerGivenName(mixed $value): self
    {
        return $this->setParameter('customerGivenName', $value);
    }

    public function getCustomerSurname(): mixed
    {
        return $this->getParameter('customerSurname');
    }

    public function setCustomerSurname(mixed $value): self
    {
        return $this->setParameter('customerSurname', $value);
    }

    public function getCustomerEmail(): mixed
    {
        return $this->getParameter('customerEmail');
    }

    public function setCustomerEmail(mixed $value): self
    {
        return $this->setParameter('customerEmail', $value);
    }

    public function getBillingCity(): mixed
    {
        return $this->getParameter('billingCity');
    }

    public function setBillingCity(mixed $value): self
    {
        return $this->setParameter('billingCity', $value);
    }

    public function getBillingCountry(): mixed
    {
        return $this->getParameter('billingCountry');
    }

    public function setBillingCountry(mixed $value): self
    {
        return $this->setParameter('billingCountry', $value);
    }

    public function getBillingState(): mixed
    {
        return $this->getParameter('billingState');
    }

    public function setBillingState(mixed $value): self
    {
        return $this->setParameter('billingState', $value);
    }

    public function getBillingStreet(): mixed
    {
        return $this->getParameter('billingStreet');
    }

    public function setBillingStreet(mixed $value): self
    {
        return $this->setParameter('billingStreet', $value);
    }

    public function getBillingPostCode(): mixed
    {
        return $this->getParameter('billingPostCode');
    }

    public function setBillingPostCode(mixed $value): self
    {
        return $this->setParameter('billingPostCode', $value);
    }

    public function getChallengeIndicator(): string
    {
        return $this->getParameter('challengeIndicator') ?? '01';
    }

    public function setChallengeIndicator(mixed $data): self
    {
        return $this->setParameter('challengeIndicator', $data);
    }

    /**
     * @return array<string>|null
     */
    public function getCustomerBrowser(): ?array
    {
        return $this->getParameter('customerBrowser');
    }

    /**
     * @param array<string>|null $data
     */
    public function setCustomerBrowser(?array $data): self
    {
        return $this->setParameter('customerBrowser', $data);
    }
}
