<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'payment_points')]
#[ORM\Entity(readOnly: true)]
class PaymentPoints
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    // TODO Maybe will change to PointsType?
    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    private readonly string $type;

    #[ORM\Column(
        type: 'integer'
    )]
    private readonly int $quantity;

    public function __construct(string $type, int $quantity)
    {
        $this->type = $type;
        $this->quantity = $quantity;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
