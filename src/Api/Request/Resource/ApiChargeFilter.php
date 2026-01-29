<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use App\Api\Serializer\JmsTypes;
use App\Api\Validation\ContainsArrayOfValidEnumValues;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class ApiChargeFilter
{
    #[Assert\GreaterThan(0)]
    protected ?int $chargeId = null;

    protected ?string $checkoutId = null;

    protected ?string $merchantId = null;

    protected ?string $tripId = null;

    protected ?string $providerRefId = null;

    #[Assert\DateTime]
    protected ?string $createdFrom = null;

    #[Assert\DateTime]
    #[Assert\Expression(
        '!(this.getCreatedFrom() && this.getCreatedTo() && this.getCreatedTo() < this.getCreatedFrom())',
        'The end date must be greater than the start date.'
    )]
    protected ?string $createdTo = null;

    #[Assert\DateTime]
    protected ?string $updatedFrom = null;

    #[Assert\DateTime]
    #[Assert\Expression(
        '!(this.getUpdatedFrom() && this.getUpdatedTo() && this.getUpdatedTo() < this.getUpdatedFrom())',
        'The end date must be greater than the start date.'
    )]
    protected ?string $updatedTo = null;

    /** @var array<string>|null */
    #[JMS\Type(JmsTypes::ARRAY_STRING)]
    #[ContainsArrayOfValidEnumValues(CheckoutChargeStatus::class)]
    protected ?array $chargeStatuses = null;

    /** @var array<string>|null */
    #[JMS\Type(JmsTypes::ARRAY_STRING)]
    #[ContainsArrayOfValidEnumValues(Provider::class)]
    protected ?array $providers = null;

    /** @var array<string>|null */
    #[JMS\Type(JmsTypes::ARRAY_STRING)]
    #[ContainsArrayOfValidEnumValues(PaymentOption::class)]
    protected ?array $paymentOptions = null;

    /** @var array<string>|null */
    #[JMS\Type(JmsTypes::ARRAY_STRING)]
    #[ContainsArrayOfValidEnumValues(Currency::class)]
    protected ?array $currencies = null;

    /** @var array<string>|null */
    #[JMS\Type(JmsTypes::ARRAY_STRING)]
    #[ContainsArrayOfValidEnumValues(CheckoutChargeType::class)]
    protected ?array $chargeTypes = null;

    #[Assert\GreaterThan(0)]
    protected ?int $amountFrom = null;

    #[Assert\GreaterThan(['propertyPath' => 'amountFrom'])]
    protected ?int $amountTo = null;

    public function getChargeId(): ?int
    {
        return $this->chargeId;
    }

    public function getCheckoutId(): ?string
    {
        return $this->checkoutId;
    }

    public function getMerchantId(): ?string
    {
        return $this->merchantId;
    }

    public function getProviderRefId(): ?string
    {
        return $this->providerRefId;
    }

    public function getTripId(): ?string
    {
        return $this->tripId;
    }

    public function getCreatedFrom(): ?string
    {
        return $this->createdFrom;
    }

    public function getCreatedTo(): ?string
    {
        return $this->createdTo;
    }

    public function getUpdatedFrom(): ?string
    {
        return $this->updatedFrom;
    }

    public function getUpdatedTo(): ?string
    {
        return $this->updatedTo;
    }

    /**
     * @return array<string>|null
     */
    public function getChargeStatuses(): ?array
    {
        return $this->chargeStatuses;
    }

    /**
     * @return array<string>|null
     */
    public function getProviders(): ?array
    {
        return $this->providers;
    }

    /**
     * @return array<string>|null
     */
    public function getPaymentOptions(): ?array
    {
        return $this->paymentOptions;
    }

    /**
     * @return array<string>|null
     */
    public function getCurrencies(): ?array
    {
        return $this->currencies;
    }

    /**
     * @return array<string>|null
     */
    public function getChargeTypes(): ?array
    {
        return $this->chargeTypes;
    }

    public function getAmountFrom(): ?int
    {
        return $this->amountFrom;
    }

    public function getAmountTo(): ?int
    {
        return $this->amountTo;
    }
}
