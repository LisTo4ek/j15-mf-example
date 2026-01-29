<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Repository\ProviderRule\ProviderRuleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'provider_rule')]
#[ORM\Entity(repositoryClass: ProviderRuleRepository::class)]
#[ORM\Index(
    name: 'IDX_PAYMENT_OPTION_CURRENCY_BRAND_ACTIVE',
    columns: ['paymentOption', 'paymentCurrency', 'cardBrand', 'active']
)]
#[ORM\Index(
    name: 'IDX_PROVIDER',
    columns: ['provider']
)]
class ProviderRule implements \Stringable
{
    #[ORM\Id]
    #[ORM\Column(
        type: Types::INTEGER,
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    // Conditions.

    #[ORM\Column(type: Types::STRING, nullable: false, enumType: PaymentOption::class)]
    private PaymentOption $paymentOption;

    #[ORM\Column(type: Types::STRING, nullable: true, enumType: Currency::class)]
    private ?Currency $paymentCurrency;

    #[ORM\Column(type: Types::STRING, nullable: true, enumType: CardBrand::class)]
    private ?CardBrand $cardBrand = null;

    #[ORM\Column(type: Types::STRING, nullable: true, enumType: CheckoutFlowType::class)]
    private ?CheckoutFlowType $checkoutFlowType = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true, options: ['default' => null])]
    private ?bool $isRevenue = null;

    #[Assert\LessThan(9_999_999_999_999)]
    #[Assert\GreaterThan(0)]
    #[ORM\Column(type: Types::DECIMAL, precision: 15, scale: 2, nullable: true, options: ['unsigned' => true])]
    private ?float $minAmount = null;

    #[Assert\LessThan(9_999_999_999_999)]
    #[Assert\GreaterThan(0)]
    #[ORM\Column(type: Types::DECIMAL, precision: 15, scale: 2, nullable: true, options: ['unsigned' => true])]
    private ?float $maxAmount = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => true])]
    private bool $active = true;

    // Decision.

    #[ORM\Column(type: Types::STRING, nullable: false, enumType: Provider::class)]
    private Provider $provider;

    #[ORM\Column(type: Types::STRING, nullable: false, enumType: CheckoutChargeType::class)]
    private CheckoutChargeType $chargeType = CheckoutChargeType::PAYMENT;

    #[Assert\LessThanOrEqual(100)]
    #[Assert\GreaterThanOrEqual(1)]
    #[ORM\Column(type: Types::INTEGER, options: ['unsigned' => true, 'default' => 1])]
    private int $priority = 1;

    public function __construct(
        PaymentOption $paymentOption,
        ?Currency $paymentCurrency,
        Provider $provider,
    ) {
        $this->paymentOption = $paymentOption;
        $this->paymentCurrency = $paymentCurrency;
        $this->provider = $provider;
    }

    public function __toString(): string
    {
        return \implode(', ', [
            $this->id ?? 'new',
            $this->paymentOption->value,
            $this->paymentCurrency->value ?? 'any',
            $this->cardBrand->value ?? 'any',
            $this->checkoutFlowType->value ?? 'any',
            $this->isRevenue === null ? 'any' : ($this->isRevenue ? 'revenue' : 'non-revenue'),
            $this->maxAmount === null ? 'any' : $this->maxAmount,
            $this->active ? 'active' : 'inactive',
            $this->provider->value,
            $this->chargeType->value,
            $this->priority,
        ]);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPaymentOption(): PaymentOption
    {
        return $this->paymentOption;
    }

    public function setPaymentOption(PaymentOption $paymentOption): void
    {
        $this->paymentOption = $paymentOption;
    }

    public function getPaymentCurrency(): ?Currency
    {
        return $this->paymentCurrency;
    }

    public function setPaymentCurrency(?Currency $paymentCurrency): void
    {
        $this->paymentCurrency = $paymentCurrency;
    }

    public function getCardBrand(): ?CardBrand
    {
        return $this->cardBrand;
    }

    public function setCardBrand(?CardBrand $cardBrand): void
    {
        $this->cardBrand = $cardBrand;
    }

    public function getCheckoutFlowType(): ?CheckoutFlowType
    {
        return $this->checkoutFlowType;
    }

    public function setCheckoutFlowType(?CheckoutFlowType $checkoutFlowType): void
    {
        $this->checkoutFlowType = $checkoutFlowType;
    }

    public function getIsRevenue(): ?bool
    {
        return $this->isRevenue;
    }

    public function setIsRevenue(?bool $isRevenue): void
    {
        $this->isRevenue = $isRevenue;
    }

    public function getMinAmount(): ?float
    {
        return $this->minAmount;
    }

    public function setMinAmount(?float $minAmount): void
    {
        $this->minAmount = $minAmount;
    }

    public function getMaxAmount(): ?float
    {
        return $this->maxAmount;
    }

    public function setMaxAmount(?float $maxAmount): void
    {
        $this->maxAmount = $maxAmount;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getProvider(): Provider
    {
        return $this->provider;
    }

    public function setProvider(Provider $provider): void
    {
        $this->provider = $provider;
    }

    public function getChargeType(): CheckoutChargeType
    {
        return $this->chargeType;
    }

    public function setChargeType(CheckoutChargeType $chargeType): void
    {
        $this->chargeType = $chargeType;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function setPriority(int $priority): void
    {
        $this->priority = $priority;
    }
}
