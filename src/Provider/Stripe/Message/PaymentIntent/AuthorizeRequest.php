<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Message\PaymentIntent;

use Omnipay\Common\CreditCard;
use Omnipay\Stripe\Message\PaymentIntents\AuthorizeRequest as OmnipayAuthorizeRequest;

class AuthorizeRequest extends OmnipayAuthorizeRequest
{
    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        $data = parent::getData();

        $data = $this->configureSource($data);
        $data = $this->configurePaymentCard($data);
        $data = $this->configureThreeDSecure($data);
        $data = $this->configureConfirmationMethod($data);
        $data = $this->configureMetadata($data);
        $data = $this->configureStatementDescriptor($data);

        return $this->configureMandateData($data);
    }

    public function getStatementDescriptorSuffix(): ?string
    {
        return $this->getParameter('statementDescriptorSuffix');
    }

    public function setStatementDescriptorSuffix(?string $value): self
    {
        $value = str_replace(['<', '>', '"', '\''], '', $value);

        return $this->setParameter('statementDescriptorSuffix', $value);
    }

    public function setRequestThreeDSecure(mixed $value): self
    {
        return $this->setParameter('request_three_d_secure', (bool) $value);
    }

    public function getRequestThreeDSecure(): bool
    {
        return (bool) $this->getParameter('request_three_d_secure');
    }

    /**
     * @param array<string, mixed>|null $value
     */
    public function setMandateData(?array $value): self
    {
        return $this->setParameter('mandate_data', $value);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getMandateData(): ?array
    {
        return $this->getParameter('mandate_data');
    }

    public function setCard(mixed $value): self
    {
        return $this->setParameter('card', $value);
    }

    /**
     * @return CreditCard|array<string, mixed>|null
     *
     * @phpstan-ignore-next-line
     */
    public function getCard(): CreditCard|array|null
    {
        return $this->getParameter('card');
    }

    public function setMerchantTransactionId(?string $value): self
    {
        return $this->setParameter('merchantTransactionId', $value);
    }

    public function getMerchantTransactionId(): ?string
    {
        return $this->getParameter('merchantTransactionId');
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureSource(array $data): array
    {
        if ($this->getSource()) {
            $data['source'] = $this->getSource();
            $data['payment_method_types'] = [
                'card',
            ];
            $data['payment_method_options'] = [
                'card' => [
                    'moto' => 'true',
                ],
            ];

            unset($data['payment_method']);
            unset($data['off_session']);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureThreeDSecure(array $data): array
    {
        if ($this->getRequestThreeDSecure()) {
            $data['payment_method_options']['card']['request_three_d_secure'] = 'challenge';
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureConfirmationMethod(array $data): array
    {
        $data['confirmation_method'] = 'automatic';

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureMetadata(array $data): array
    {
        if ($this->getMerchantTransactionId()) {
            $data['metadata'] = [
                'merchant_transaction_id' => $this->getMerchantTransactionId(),
            ];
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configurePaymentCard(array $data): array
    {
        if (!$this->getCard()) {
            return $data;
        }

        unset($data['payment_method']);

        $data['payment_method_data']['type'] = 'card';
        $data['payment_method_data']['card'] = $this->configureCardData();

        $data['payment_method_data']['billing_details'] = $this->configureBillingDetails();

        if (!$this->getConfirm()) {
            return $data;
        }

        if ($this->getMandateData()) {
            $mandateData = $this->getMandateData();

            $data['payment_method_data']['ip'] = $mandateData['ip'];
            $data['payment_method_data']['user_agent'] = $mandateData['userAgent'];
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function configureCardData(): array
    {
        $cardData = $this->getCard();

        return \array_filter([
            'number' => $cardData['number'],
            'exp_month' => $cardData['expiryMonth'],
            'exp_year' => $cardData['expiryYear'],
            'cvc' => $cardData['cvv'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function configureBillingDetails(): array
    {
        $cardData = $this->getCard();

        return \array_filter([
            'email' => $cardData['email'] ?? null,
            'name' => \sprintf('%s %s', $cardData['firstName'] ?: '', $cardData['lastName'] ?: ''),
            'address' => \array_filter([
                'city' => $cardData['billingCity'] ?? null,
                'country' => $cardData['billingCountry'] ?? null,
                'line1' => $cardData['billingAddress1'] ?? null,
                'line2' => $cardData['billingAddress2'] ?? null,
                'postal_code' => $cardData['billingPostcode'] ?? null,
                'state' => $cardData['billingState'] ?? null,
            ]),
        ]);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureMandateData(array $data): array
    {
        if (!$this->getConfirm()) {
            return $data;
        }

        if ($this->getMandateData()) {
            $mandateData = $this->getMandateData();

            $customerAcceptanceType = $mandateData['type'] ?? 'offline';

            $data['mandate_data']['customer_acceptance']['type'] = $customerAcceptanceType;

            if ($customerAcceptanceType === 'online') {
                $data['mandate_data']['customer_acceptance']['online']['ip_address'] = $mandateData['ip'];
                $data['mandate_data']['customer_acceptance']['online']['user_agent'] = $mandateData['userAgent'];
            }
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureStatementDescriptor(array $data): array
    {
        if ($this->getStatementDescriptorSuffix()) {
            $data['statement_descriptor_suffix'] = $this->getStatementDescriptorSuffix();
        }

        return $data;
    }
}
