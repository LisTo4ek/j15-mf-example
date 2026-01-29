<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'payment_promo_code')]
#[ORM\Entity(readOnly: true)]
class PaymentPromoCode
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
    private readonly string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }
}
