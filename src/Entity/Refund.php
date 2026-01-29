<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\Provider;
use App\Entity\Enum\RefundStatus;
use App\Repository\Refund\RefundRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Table(name: 'refund')]
#[ORM\Entity(repositoryClass: RefundRepository::class)]
#[ORM\Index(name: 'IDX_CHECKOUT_ID', columns: ['checkoutId'])]
#[ORM\Index(name: 'IDX_PROVIDER_PROVIDER_REF_ID', columns: ['provider', 'providerRefId'])]
#[ORM\Index(name: 'IDX_STATUS_UPDATED_AT', columns: ['status', 'updatedAt'])]
#[ORM\Index(name: 'IDX_CREATED_AT_STATUS', columns: ['createdAt', 'status'])]
class Refund
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'uuid',
        unique: true
    )]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    private Uuid $id;

    #[ORM\ManyToOne(targetEntity: Checkout::class, inversedBy: 'refunds')]
    #[ORM\JoinColumn(
        name: 'checkoutId',
        referencedColumnName: 'id',
        nullable: false
    )]
    private readonly Checkout $checkout;

    #[ORM\ManyToOne(targetEntity: CheckoutCharge::class)]
    #[ORM\JoinColumn(
        name: 'chargeId',
        referencedColumnName: 'id',
        nullable: false
    )]
    private readonly CheckoutCharge $checkoutCharge;

    #[ORM\Column(
        type: 'string',
        enumType: RefundStatus::class
    )]
    private RefundStatus $status;

    #[ORM\Column(
        type: 'decimal',
        precision: 15,
        scale: 2,
        options: ['unsigned' => true]
    )]
    private float $amount;

    #[ORM\Column(
        type: 'string',
        enumType: Provider::class
    )]
    private readonly Provider $provider;

    #[ORM\Column(
        type: 'string',
        nullable: true
    )]
    private ?string $providerRefId = null;

    #[ORM\Column(
        type: 'string',
        nullable: true
    )]
    private ?string $providerTransactionId = null;

    #[ORM\Column(
        type: 'datetime_immutable'
    )]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(
        type: 'datetime_immutable'
    )]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        Checkout $checkout,
        CheckoutCharge $checkoutCharge,
        float $amount,
        Provider $provider,
        ?\DateTimeImmutable $createdAt = null
    ) {
        $this->id = Uuid::v4();
        $this->status = RefundStatus::CREATED;
        $this->checkout = $checkout;
        $this->checkoutCharge = $checkoutCharge;
        $this->amount = $amount;
        $this->provider = $provider;
        $this->createdAt = $createdAt ?? new \DateTimeImmutable();
        $this->setUpdatedAtNow();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getStatus(): RefundStatus
    {
        return $this->status;
    }

    public function setStatus(RefundStatus $status): void
    {
        $this->status = $status;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): void
    {
        $this->amount = $amount;
    }

    public function getProviderRefId(): ?string
    {
        return $this->providerRefId;
    }

    public function setProviderRefId(?string $providerRefId): void
    {
        $this->providerRefId = $providerRefId;
    }

    public function getProviderTransactionId(): ?string
    {
        return $this->providerTransactionId;
    }

    public function setProviderTransactionId(?string $providerTransactionId): void
    {
        $this->providerTransactionId = $providerTransactionId;
    }

    public function getCheckout(): Checkout
    {
        return $this->checkout;
    }

    public function getCheckoutCharge(): CheckoutCharge
    {
        return $this->checkoutCharge;
    }

    public function getProvider(): Provider
    {
        return $this->provider;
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
}
