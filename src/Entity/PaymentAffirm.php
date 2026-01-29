<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'payment_affirm')]
#[ORM\Entity(readOnly: true)]
class PaymentAffirm
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    private readonly string $orderId;

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    private readonly string $affirmCheckoutId;

    public function __construct(string $orderId, string $affirmCheckoutId)
    {
        $this->orderId = $orderId;
        $this->affirmCheckoutId = $affirmCheckoutId;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getAffirmCheckoutId(): string
    {
        return $this->affirmCheckoutId;
    }
}
