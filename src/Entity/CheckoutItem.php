<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\Currency;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_item')]
#[ORM\Entity(readOnly: true)]
#[ORM\Index(name: 'IDX_CHECKOUT_ID', columns: ['checkoutId'])]
class CheckoutItem
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Checkout::class, inversedBy: 'items')]
    #[ORM\JoinColumn(
        name: 'checkoutId',
        referencedColumnName: 'id',
        nullable: false
    )]
    private readonly Checkout $checkout;

    #[ORM\Column(
        type: 'string',
        enumType: CheckoutItemType::class
    )]
    private readonly CheckoutItemType $type;

    #[ORM\Column(
        type: 'boolean',
        options: ['default' => false]
    )]
    private readonly bool $amountDiff;

    #[ORM\Column(
        type: 'decimal',
        precision: 15,
        scale: 2,
    )]
    private readonly float $amount;

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    private readonly string $description;

    public function __construct(
        Checkout $checkout,
        CheckoutItemType $type,
        float $amount,
        string $description,
        bool $amountDiff = false,
    ) {
        $this->checkout = $checkout;
        $this->checkout->addItem($this);

        $this->type = $type;
        $this->amount = $amount;
        $this->description = $description;
        $this->amountDiff = $amountDiff;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCheckout(): Checkout
    {
        return $this->checkout;
    }

    public function getType(): CheckoutItemType
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function isAmountDiff(): bool
    {
        return $this->amountDiff;
    }

    public function getCurrency(): Currency
    {
        return $this->checkout->getCurrency();
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
