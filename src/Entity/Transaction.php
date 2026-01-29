<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Repository\Transaction\TransactionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'transaction')]
#[ORM\Entity(repositoryClass: TransactionRepository::class)]
#[ORM\Index(name: 'IDX_CHARGE_TYPE', columns: ['chargeId', 'type'])]
#[ORM\Index(name: 'IDX_STATUS', columns: ['status'])]
#[ORM\Index(name: 'IDX_PROVIDER_REF', columns: ['provider', 'providerRefId'])]
class Transaction
{
    #[ORM\Id]
    #[ORM\Column(
        type: Types::INTEGER,
        unique: true,
        options: ['unsigned' => true],
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CheckoutCharge::class, inversedBy: 'transactions')]
    #[ORM\JoinColumn(
        name: 'chargeId',
        referencedColumnName: 'id',
        nullable: false,
    )]
    private readonly CheckoutCharge $charge;

    #[ORM\Column(
        type: Types::STRING,
        length: 1,
        enumType: TransactionType::class,
    )]
    private readonly TransactionType $type;

    #[ORM\Column(
        type: Types::STRING,
        length: 1,
        enumType: TransactionStatus::class,
    )]
    private TransactionStatus $status = TransactionStatus::CREATED;

    // Can not be readonly because https://github.com/doctrine/orm/issues/9505
    #[ORM\Column(
        type: Types::DECIMAL,
        precision: 15,
        scale: 2,
        options: ['unsigned' => true],
    )]
    private float $amount;

    #[ORM\Column(
        type: Types::STRING,
        enumType: Provider::class
    )]
    private readonly Provider $provider;

    #[ORM\Column(
        type: Types::STRING,
        nullable: true
    )]
    private ?string $providerRefId = null;

    #[ORM\Column(
        type: Types::TEXT,
        nullable: true
    )]
    private ?string $declineReason = null;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
        nullable: false
    )]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
        nullable: true
    )]
    private ?\DateTimeImmutable $processedAt = null;

    #[ORM\Column(
        type: Types::BOOLEAN,
        nullable: false,
        options: ['default' => false],
    )]
    private bool $cancelled = false;

    #[ORM\Column(
        type: Types::BOOLEAN,
        nullable: false,
        options: ['default' => false],
    )]
    private bool $auto = false;

    public function __construct(
        CheckoutCharge $charge,
        TransactionType $type,
        float $amount,
        Provider $provider,
    ) {
        $this->charge = $charge;
        $this->type = $type;
        $this->amount = $amount;
        $this->provider = $provider;
        $this->createdAt = new \DateTimeImmutable();

        $charge->addTransaction($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCharge(): CheckoutCharge
    {
        return $this->charge;
    }

    public function getType(): TransactionType
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): void
    {
        $this->amount = $amount;
    }

    public function getProvider(): Provider
    {
        return $this->provider;
    }

    public function getStatus(): TransactionStatus
    {
        return $this->status;
    }

    public function setStatus(TransactionStatus $status): void
    {
        $this->status = $status;
    }

    public function getProviderRefId(): ?string
    {
        return $this->providerRefId;
    }

    public function setProviderRefId(?string $providerRefId): void
    {
        $this->providerRefId = $providerRefId;
    }

    public function getDeclineReason(): ?string
    {
        return $this->declineReason;
    }

    public function setDeclineReason(?string $declineReason): void
    {
        $this->declineReason = $declineReason;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getProcessedAt(): ?\DateTimeImmutable
    {
        return $this->processedAt;
    }

    public function setProcessedAt(?\DateTimeImmutable $processedAt): void
    {
        $this->processedAt = $processedAt;
    }

    public function isCancelled(): bool
    {
        return $this->cancelled;
    }

    public function setCancelled(bool $cancelled): void
    {
        $this->cancelled = $cancelled;
    }

    public function isAuto(): bool
    {
        return $this->auto;
    }

    public function setAuto(bool $auto): void
    {
        $this->auto = $auto;
    }
}
