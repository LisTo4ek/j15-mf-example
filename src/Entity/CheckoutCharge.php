<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Collection\TransactionCollection;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Enum\TripStatus;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_charge')]
#[ORM\Entity(repositoryClass: CheckoutChargeRepository::class)]
#[ORM\Index(name: 'IDX_CHECKOUT_PAYMENT_ID', columns: ['checkoutPaymentId'])]
#[ORM\Index(name: 'IDX_TYPE_STATUS', columns: ['type', 'status'])]
#[ORM\Index(name: 'IDX_AUTHORIZED_AT', columns: ['authorizedAt'])]
#[ORM\Index(name: 'IDX_CAPTURED_AT', columns: ['capturedAt'])]
#[ORM\Index(name: 'IDX_CREATED_AT', columns: ['createdAt'])]
#[ORM\Index(name: 'IDX_PROVIDER_PROVIDER_REF_ID', columns: ['provider', 'providerRefId'])]
class CheckoutCharge
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CheckoutPayment::class, inversedBy: 'charges')]
    #[ORM\JoinColumn(
        name: 'checkoutPaymentId',
        referencedColumnName: 'id',
        nullable: false
    )]
    private readonly CheckoutPayment $checkoutPayment;

    #[ORM\Column(
        type: 'string',
        enumType: CheckoutChargeType::class,
        options: ['default' => CheckoutChargeType::PAYMENT]
    )]
    private CheckoutChargeType $type;

    // TODO can not be readonly because https://github.com/doctrine/orm/issues/9505
    #[ORM\Column(
        type: 'decimal',
        precision: 15,
        scale: 2,
        options: ['unsigned' => true]
    )]
    private float $amount;

    /**
     * @deprecated Moved to Transaction
     */
    #[ORM\Column(
        type: 'decimal',
        precision: 15,
        scale: 2,
        nullable: true,
        options: ['unsigned' => true],
    )]
    private ?float $capturedAmount = null;

    #[ORM\Column(
        type: 'string',
        nullable: true,
        enumType: Provider::class,
    )]
    private ?Provider $provider;

    #[ORM\ManyToOne(targetEntity: ProviderAccount::class)]
    #[ORM\JoinColumn(
        name: 'providerAccountId',
        referencedColumnName: 'id',
        nullable: true
    )]
    private ?ProviderAccount $providerAccount = null;

    #[ORM\Column(
        type: 'string',
        nullable: true
    )]
    private ?string $providerRefId = null;

    /**
     * @deprecated Moved to Transaction
     */
    #[ORM\Column(
        type: 'string',
        nullable: true
    )]
    private ?string $providerVoidRefId = null;

    /**
     * @TODO Rename to orderReference
     */
    #[ORM\Column(
        type: 'string',
        nullable: true
    )]
    private ?string $providerTransactionId = null;

    #[ORM\Column(
        type: 'string',
        enumType: CheckoutChargeStatus::class
    )]
    private CheckoutChargeStatus $status;

    #[ORM\Column(
        type: 'text',
        nullable: true
    )]
    private ?string $returnUrl = null;

    #[ORM\Column(
        type: 'boolean',
        nullable: true
    )]
    private ?bool $check3ds = null;

    #[ORM\Column(
        type: 'string',
        nullable: true,
        enumType: ThreeDSecureStatus::class
    )]
    private ?ThreeDSecureStatus $status3ds = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => false])]
    private bool $isFinalStatus = false;

    /**
     * @deprecated Moved to Transaction
     */
    #[ORM\Column(
        type: 'text',
        nullable: true
    )]
    private ?string $declineReason = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => false])]
    private bool $risky = false;

    /** @var Collection<int, CheckoutItem> */
    #[ORM\ManyToMany(
        targetEntity: CheckoutItem::class,
        fetch: 'EXTRA_LAZY'
    )]
    #[ORM\JoinTable(
        name: 'checkout_charge_item',
        joinColumns: [
            new ORM\JoinColumn(
                name: 'checkoutcharge_id', // Because of doctrine bug in prev.version
                referencedColumnName: 'id',
            ),
        ],
        inverseJoinColumns: [
            new ORM\JoinColumn(
                name: 'checkoutitem_id', // Because of doctrine bug in prev.version
                referencedColumnName: 'id',
            ),
        ],
    )]
    private Collection $items;

    /**
     * @deprecated Moved to Transaction
     */
    #[ORM\Column(
        type: 'datetime_immutable',
        nullable: true
    )]
    private ?\DateTimeImmutable $authorizedAt;

    /**
     * @deprecated Moved to Transaction
     */
    #[ORM\Column(
        type: 'datetime_immutable',
        nullable: true
    )]
    private ?\DateTimeImmutable $capturedAt;

    #[ORM\Column(
        type: 'datetime_immutable',
        nullable: true
    )]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(
        type: 'datetime_immutable',
    )]
    private \DateTimeImmutable $createdAt;

    /** @var Collection<int, Transaction> */
    #[ORM\OneToMany(targetEntity: Transaction::class, mappedBy: 'charge', cascade: ['persist'])]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $transactions;

    public function __construct(
        CheckoutPayment $checkoutPayment,
        float $amount,
        ?Provider $provider,
        CheckoutChargeType $type = CheckoutChargeType::PAYMENT,
        ?\DateTimeImmutable $authorizedAt = null,
        ?\DateTimeImmutable $capturedAt = null,
        ?\DateTimeImmutable $createdAt = null,
    ) {
        $this->amount = $amount;
        $this->status = CheckoutChargeStatus::CREATED;
        $this->provider = $provider;
        $this->type = $type;
        $this->authorizedAt = $authorizedAt;
        $this->capturedAt = $capturedAt;
        $this->createdAt = $createdAt ?? new \DateTimeImmutable();

        $this->items = new ArrayCollection();
        $this->transactions = new TransactionCollection();

        $this->checkoutPayment = $checkoutPayment;
        $this->checkoutPayment->addCharge($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): CheckoutChargeType
    {
        return $this->type;
    }

    public function getCheckoutPayment(): CheckoutPayment
    {
        return $this->checkoutPayment;
    }

    public function getCheckout(): Checkout
    {
        return $this->getCheckoutPayment()->getCheckout();
    }

    public function getPaymentOption(): PaymentOption
    {
        return $this->getCheckoutPayment()->getPaymentOption();
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    /**
     * @deprecated
     */
    public function getCapturedAmount(): ?float
    {
        return $this->capturedAmount;
    }

    /**
     * @deprecated
     */
    public function setCapturedAmount(?float $capturedAmount): void
    {
        $this->capturedAmount = $capturedAmount;
    }

    public function getCurrency(): Currency
    {
        return $this->getCheckoutPayment()->getCurrency();
    }

    public function getStatus(): CheckoutChargeStatus
    {
        return $this->status;
    }

    public function setStatus(CheckoutChargeStatus $status): void
    {
        $this->status = $status;
    }

    public function getReturnUrl(): ?string
    {
        return $this->returnUrl;
    }

    public function setReturnUrl(?string $returnUrl): void
    {
        $this->returnUrl = $returnUrl;
    }

    public function getProvider(): ?Provider
    {
        return $this->provider;
    }

    public function setProvider(?Provider $provider): void
    {
        $this->provider = $provider;
    }

    public function getProviderAccount(): ?ProviderAccount
    {
        return $this->providerAccount;
    }

    public function setProviderAccount(?ProviderAccount $providerAccount): void
    {
        $this->providerAccount = $providerAccount;
    }

    public function getProviderRefId(): ?string
    {
        return $this->providerRefId;
    }

    public function setProviderRefId(?string $providerRefId): void
    {
        $this->providerRefId = $providerRefId;
    }

    /**
     * @deprecated
     */
    public function getProviderVoidRefId(): ?string
    {
        return $this->providerVoidRefId;
    }

    /**
     * @deprecated
     */
    public function setProviderVoidRefId(?string $providerVoidRefId): void
    {
        $this->providerVoidRefId = $providerVoidRefId;
    }

    public function getOrderReference(): ?string
    {
        return $this->providerTransactionId;
    }

    public function setOrderReference(?string $orderReference): void
    {
        $this->providerTransactionId = $orderReference;
    }

    public function getCheck3ds(): ?bool
    {
        return $this->check3ds;
    }

    public function setCheck3ds(?bool $check3ds): void
    {
        $this->check3ds = $check3ds;
    }

    public function getStatus3ds(): ?ThreeDSecureStatus
    {
        return $this->status3ds;
    }

    public function setStatus3ds(?ThreeDSecureStatus $status3ds): void
    {
        $this->status3ds = $status3ds;
    }

    public function isFinalStatus(): bool
    {
        return $this->isFinalStatus;
    }

    public function setIsFinalStatus(bool $isFinalStatus): void
    {
        $this->isFinalStatus = $isFinalStatus;
    }

    public function isRisky(): bool
    {
        return $this->risky;
    }

    public function setRisky(bool $risky): void
    {
        $this->risky = $risky;
    }

    /**
     * @deprecated
     */
    public function setDeclineReason(?string $declineReason): void
    {
        $this->declineReason = $declineReason;
    }

    /**
     * @deprecated
     */
    public function getDeclineReason(): ?string
    {
        return $this->declineReason;
    }

    /**
     * @return Collection<int, CheckoutItem>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    /**
     * @deprecated
     */
    public function getAuthorizedAt(): ?\DateTimeImmutable
    {
        return $this->authorizedAt;
    }

    /**
     * @deprecated
     */
    public function setAuthorizedAt(?\DateTimeImmutable $authorizedAt): void
    {
        $this->authorizedAt = $authorizedAt;
    }

    /**
     * @deprecated
     */
    public function setAuthorizedAtNow(): void
    {
        $this->authorizedAt = new \DateTimeImmutable();
    }

    /**
     * @deprecated
     */
    public function getCapturedAt(): ?\DateTimeImmutable
    {
        return $this->capturedAt;
    }

    /**
     * @deprecated
     */
    public function setCapturedAt(?\DateTimeImmutable $capturedAt): void
    {
        $this->capturedAt = $capturedAt;
    }

    /**
     * @deprecated
     */
    public function setCapturedAtNow(): void
    {
        $this->capturedAt = new \DateTimeImmutable();
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getTransactions(): TransactionCollection
    {
        if (!$this->transactions instanceof TransactionCollection) {
            $this->transactions = new TransactionCollection($this->transactions->toArray());
        }

        return $this->transactions;
    }

    public function addTransaction(Transaction $transaction): void
    {
        if (!$this->transactions->contains($transaction)) {
            $this->transactions->add($transaction);
        }
    }

    public function filterTransactions(
        ?TransactionType $type,
        ?TransactionStatus $status = null,
    ): TransactionCollection {
        return $this->getTransactions()
            ->withType($type)
            ->withStatus($status);
    }

    public function findTransaction(
        TransactionType $type,
        ?TransactionStatus $status = null,
    ): ?Transaction {
        return $this->filterTransactions($type, $status)->last();
    }

    public function findLastTransactionWithDeclineReason(
        ?TransactionType $type = null,
        ?TransactionStatus $status = null,
    ): ?Transaction {
        return $this->filterTransactions($type, $status)
            ->withDeclineReason()
            ->last();
    }

    public function findSuccessTransaction(
        TransactionType $type,
    ): ?Transaction {
        return $this->findTransaction($type, TransactionStatus::SUCCESS);
    }

    public function findProviderTransaction(
        TransactionType $type,
        string $refId,
    ): ?Transaction {
        return $this->getTransactions()
            ->withType($type)
            ->withRefId($refId)
            ->last();
    }

    public function get3DSecureShortInfo(): string
    {
        if ($this->getCheck3ds() === null) {
            return '';
        }

        $info = $this->getCheck3ds() ? 'Yes' : 'No';
        if ($this->getStatus3ds()) {
            $info .= ' ' . $this->getStatus3ds()->value;
        }

        return $info;
    }

    public function getTripStatus(): ?TripStatus
    {
        return $this->getCheckout()->getTripStatus();
    }
}
