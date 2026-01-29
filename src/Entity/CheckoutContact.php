<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_contact')]
#[ORM\Entity]
class CheckoutContact
{
    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $name = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $phone = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $email = '';

    #[ORM\Id]
    #[ORM\OneToOne(targetEntity: Checkout::class, inversedBy: 'contact')]
    #[ORM\JoinColumn(name: 'checkoutId', referencedColumnName: 'id')]
    private readonly Checkout $checkout;

    public function __construct(
        Checkout $checkout
    ) {
        $this->checkout = $checkout;
    }

    public function getCheckout(): Checkout
    {
        return $this->checkout;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
}
