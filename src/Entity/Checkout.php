<?php

declare(strict_types=1);

namespace App\Entity;

use App\Domain\Checkout\Interfaces\CheckoutChargesHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutPaymentsHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutStatusHolderInterface;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\TripStatus;
use App\Repository\Checkout\CheckoutRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Table(name: 'checkout')]
#[ORM\Entity(repositoryClass: CheckoutRepository::class)]
#[ORM\Index(name: 'IDX_STATUS_UPDATED_AT', columns: ['status', 'updatedAt'])]
#[ORM\Index(name: 'IDX_STATUS_CREATED_AT', columns: ['status', 'createdAt'])]
#[ORM\Index(name: 'IDX_CREATED_AT', columns: ['createdAt'])]
#[ORM\Index(name: 'IDX_CUSTOMER_ID', columns: ['customerId'])]
#[ORM\Index(name: 'IDX_STATUS_REF_ID', columns: ['refId'])]
#[ORM\Index(name: 'IDX_STATUS_FLOW_TYPE', columns: ['flowType'])]
#[ORM\Index(name: 'IDX_STATUS_PQ_ID', columns: ['pqId'])]
class Checkout implements CheckoutChargesHolderInterface, CheckoutStatusHolderInterface, CheckoutPaymentsHolderInterface
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'uuid',
        unique: true,
    )]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    private Uuid $id;

    #[ORM\Column(
        type: 'string',
        length: 255,
        nullable: true,
    )]
    private readonly ?string $refId;

    #[ORM\Column(
        type: 'string',
        nullable: true,
    )]
    private ?string $pqId;

    #[ORM\Column(
        type: 'string',
        length: 255,
        nullable: true,
        enumType: CheckoutFlowType::class,
        options: ['default' => null]
    )]
    private readonly ?CheckoutFlowType $flowType;

    #[ORM\Column(
        type: 'boolean',
        nullable: true,
        options: ['default' => null]
    )]
    private readonly ?bool $isRevenue;

    #[ORM\ManyToOne(targetEntity: Customer::class)]
    #[ORM\JoinColumn(name: 'customerId', referencedColumnName: 'id', nullable: true)]
    private ?Customer $customer = null;

    #[ORM\Column(
        type: 'string',
        length: 5,
        options: ['fixed' => true]
    )]
    private readonly string $locale;

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    private readonly string $ip;

    #[ORM\Column(
        type: 'string',
        length: 255,
        options: ['default' => '']
    )]
    private readonly string $userAgent;

    #[ORM\Column(
        type: 'decimal',
        precision: 15,
        scale: 2,
        options: ['unsigned' => true]
    )]
    private float $amount;

    #[ORM\Column(
        type: 'string',
        length: 3,
        enumType: Currency::class,
        options: ['fixed' => true]
    )]
    private readonly Currency $currency;

    #[ORM\OneToOne(targetEntity: CheckoutTrip::class, mappedBy: 'checkout', cascade: ['persist'])]
    private readonly CheckoutTrip $trip;

    #[ORM\OneToOne(targetEntity: CheckoutContact::class, mappedBy: 'checkout', cascade: ['persist'])]
    private readonly CheckoutContact $contact;

    #[ORM\OneToOne(targetEntity: CheckoutAddress::class, mappedBy: 'checkout', cascade: ['persist'])]
    private readonly CheckoutAddress $address;

    /** @var Collection<int, CheckoutItem> */
    #[ORM\OneToMany(
        targetEntity: CheckoutItem::class,
        mappedBy: 'checkout',
        cascade: ['persist'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $items;

    /** @var Collection<int, CheckoutPayment> */
    #[ORM\OneToMany(
        targetEntity: CheckoutPayment::class,
        mappedBy: 'checkout',
        cascade: ['persist'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $payments;

    /** @var Collection<int, Refund> */
    #[ORM\OneToMany(
        targetEntity: Refund::class,
        mappedBy: 'checkout',
        cascade: ['persist'],
        fetch: 'EXTRA_LAZY',
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $refunds;

    #[ORM\Column(
        type: 'string',
        enumType: CheckoutStatus::class
    )]
    private CheckoutStatus $status;

    #[ORM\Column(
        type: 'string',
        nullable: true,
        enumType: TripStatus::class,
        options: ['default' => null]
    )]
    private ?TripStatus $tripStatus = null;

    /** @var array<PaymentOption>|null */
    #[ORM\Column(
        type: 'simple_array',
        nullable: true,
        enumType: PaymentOption::class,
    )]
    private ?array $paymentOptions;

    #[ORM\Column(
        type: 'text',
        nullable: true
    )]
    private ?string $returnUrl = null;

    // TODO can not be readonly because https://github.com/doctrine/orm/issues/9505
    #[ORM\Column(
        type: 'datetime_immutable'
    )]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(
        type: 'datetime_immutable'
    )]
    private \DateTimeImmutable $updatedAt;

    #[ORM\Column(
        type: 'datetime_immutable',
        nullable: true
    )]
    private ?\DateTimeImmutable $tripStatusUpdatedAt;

    public function __construct(
        ?string $refId,
        string $locale,
        string $ip,
        string $userAgent,
        float $amount,
        Currency $currency,
        ?CheckoutFlowType $flowType = null,
        ?bool $isRevenue = null,
        ?\DateTimeImmutable $createdAt = null,
        ?string $pqId = null,
    ) {
        $this->id = Uuid::v4();
        $this->refId = $refId;
        $this->locale = $locale;
        $this->ip = $ip;
        $this->userAgent = $userAgent;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->flowType = $flowType;
        $this->isRevenue = $isRevenue;
        $this->trip = new CheckoutTrip($this);
        $this->contact = new CheckoutContact($this);
        $this->address = new CheckoutAddress($this);
        $this->items = new ArrayCollection();
        $this->payments = new ArrayCollection();
        $this->refunds = new ArrayCollection();
        $this->status = CheckoutStatus::CREATED;
        $this->createdAt = $createdAt ?? new \DateTimeImmutable();
        $this->pqId = $pqId;
        $this->setUpdatedAtNow();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getRefId(): ?string
    {
        return $this->refId;
    }

    public function getFlowType(): ?CheckoutFlowType
    {
        return $this->flowType;
    }

    public function isRevenue(): ?bool
    {
        return $this->isRevenue;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): void
    {
        $this->customer = $customer;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getIp(): string
    {
        return $this->ip;
    }

    public function getUserAgent(): string
    {
        return $this->userAgent;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): void
    {
        $this->amount = $amount;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function getTrip(): CheckoutTrip
    {
        return $this->trip;
    }

    public function getContact(): CheckoutContact
    {
        return $this->contact;
    }

    public function getAddress(): CheckoutAddress
    {
        return $this->address;
    }

    /**
     * @return Collection<int, CheckoutItem>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(CheckoutItem $item): void
    {
        if (!$this->getItems()->contains($item)) {
            $this->getItems()->add($item);
        }
    }

    public function clearItems(): void
    {
        $this->getItems()->clear();
    }

    /**
     * @return Collection<int, CheckoutPayment>
     */
    public function getPayments(): Collection
    {
        return $this->payments;
    }

    public function addPayment(CheckoutPayment $payment): void
    {
        if (!$this->payments->contains($payment)) {
            $this->payments->add($payment);
        }
    }

    public function clearPayments(): void
    {
        $this->payments->clear();
    }

    public function getStatus(): CheckoutStatus
    {
        return $this->status;
    }

    public function setStatus(CheckoutStatus $status): void
    {
        $this->status = $status;
    }

    public function getTripStatus(): ?TripStatus
    {
        return $this->tripStatus;
    }

    public function setTripStatus(?TripStatus $tripStatus): void
    {
        $this->tripStatus = $tripStatus;
    }

    public function getReturnUrl(): ?string
    {
        return $this->returnUrl;
    }

    public function setReturnUrl(?string $returnUrl): void
    {
        $this->returnUrl = $returnUrl;
    }

    public function getPqId(): ?string
    {
        return $this->pqId;
    }

    public function setPqId(?string $pqId): self
    {
        $this->pqId = $pqId;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAtNow(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getTripStatusUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->tripStatusUpdatedAt;
    }

    public function setTripStatusUpdatedAtNow(): void
    {
        $this->tripStatusUpdatedAt = new \DateTimeImmutable();
    }

    /**
     * @return array<PaymentOption>
     */
    public function getPaymentOptions(): array
    {
        return $this->paymentOptions ?? [];
    }

    /**
     * @param array<PaymentOption> $paymentOptions
     */
    public function setPaymentOptions(array $paymentOptions): void
    {
        $this->paymentOptions = $paymentOptions;
    }

    /**
     * @return Collection<int, Refund>
     */
    public function getRefunds(): Collection
    {
        return $this->refunds;
    }

    /**
     * @return Collection<int, CheckoutCharge>
     */
    public function getCharges(): Collection
    {
        $charges = new ArrayCollection();
        foreach ($this->getPayments() as $payment) {
            foreach ($payment->getCharges() as $charge) {
                $charges->add($charge);
            }
        }

        return $charges;
    }
}
