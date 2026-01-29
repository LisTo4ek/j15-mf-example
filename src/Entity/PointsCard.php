<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PointsCard\PointsCardRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'points_card')]
#[ORM\Entity(repositoryClass: PointsCardRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_POINTS_TYPE_TITLE', columns: ['pointsType', 'title'])]
class PointsCard
{
    #[ORM\Id]
    #[ORM\Column(
        type: Types::INTEGER,
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Points::class, inversedBy: 'pointsCards')]
    #[ORM\JoinColumn(
        name: 'pointsType',
        referencedColumnName: 'type',
        nullable: false
    )]
    private readonly Points $points;

    #[ORM\Column(
        type: Types::STRING,
        length: 255
    )]
    private string $title;

    #[ORM\Column(
        type: 'datetime_immutable'
    )]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        Points $points,
        string $title,
        ?\DateTimeImmutable $updatedAt = null,
    ) {
        $this->points = $points;
        $this->title = $title;
        $this->updatedAt = $updatedAt ?? new \DateTimeImmutable();

        $this->points->addPointsCard($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPoints(): Points
    {
        return $this->points;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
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
