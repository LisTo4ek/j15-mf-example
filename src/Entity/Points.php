<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\Currency;
use App\Repository\Points\PointsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'points')]
#[ORM\Entity(repositoryClass: PointsRepository::class)]
#[ORM\Index(name: 'IDX_TYPE_ACTIVE', columns: ['type', 'active'])]
#[UniqueEntity('type')]
class Points
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    private readonly string $type;

    #[ORM\Column(
        type: 'integer',
        options: ['unsigned' => true]
    )]
    #[Assert\LessThan(propertyPath: 'maxAmount')]
    private int $minAmount;

    #[ORM\Column(
        type: 'integer',
        options: ['default' => 1, 'unsigned' => true]
    )]
    #[Assert\GreaterThan(propertyPath: 'minAmount')]
    private int $maxAmount;

    #[ORM\Column(
        type: 'float',
        options: ['unsigned' => true]
    )]
    private float $rate;

    #[ORM\Column(
        type: 'string',
        enumType: Currency::class,
        options: ['default' => Currency::USD]
    )]
    private readonly Currency $currency;

    #[ORM\Column(
        type: 'boolean',
        options: ['default' => true]
    )]
    private bool $active;

    /** @var Collection<int, PointsCard> */
    #[ORM\OneToMany(
        targetEntity: PointsCard::class,
        mappedBy: 'points',
        cascade: ['persist'],
        fetch: 'EAGER',
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $pointsCards;

    #[ORM\Column(
        type: 'datetime_immutable'
    )]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        string $type,
        int $minAmount,
        int $maxAmount,
        float $rate,
        Currency $currency = Currency::USD,
        bool $active = true,
        ?\DateTimeImmutable $updatedAt = null,
    ) {
        $this->type = $type;
        $this->minAmount = $minAmount;
        $this->maxAmount = $maxAmount;
        $this->rate = $rate;
        $this->currency = $currency;
        $this->active = $active;
        $this->updatedAt = $updatedAt ?? new \DateTimeImmutable();

        $this->pointsCards = new ArrayCollection();
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setMinAmount(int $minAmount): void
    {
        $this->minAmount = $minAmount;
    }

    public function getMinAmount(): int
    {
        return $this->minAmount;
    }

    public function setMaxAmount(int $maxAmount): void
    {
        $this->maxAmount = $maxAmount;
    }

    public function getMaxAmount(): int
    {
        return $this->maxAmount;
    }

    public function setRate(float $rate): void
    {
        $this->rate = $rate;
    }

    public function getRate(): float
    {
        return $this->rate;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * @return Collection<int, PointsCard>
     */
    public function getPointsCards(): Collection
    {
        return $this->pointsCards;
    }

    public function addPointsCard(PointsCard $pointsCard): void
    {
        if (!$this->pointsCards->contains($pointsCard)) {
            $this->pointsCards->add($pointsCard);
        }
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function updated(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
