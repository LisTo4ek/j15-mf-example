<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_address')]
#[ORM\Entity]
class CheckoutAddress
{
    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $line1 = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $line2 = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $city = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $country = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $state = '';

    #[ORM\Column(
        type: 'string',
        length: 255
    )]
    protected string $zip = '';

    #[ORM\Id]
    #[ORM\OneToOne(targetEntity: Checkout::class, inversedBy: 'address')]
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

    public function getLine1(): string
    {
        return $this->line1;
    }

    public function setLine1(string $line1): void
    {
        $this->line1 = $line1;
    }

    public function getLine2(): string
    {
        return $this->line2;
    }

    public function setLine2(string $line2): void
    {
        $this->line2 = $line2;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): void
    {
        $this->city = $city;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): void
    {
        $this->country = $country;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }

    public function getZip(): string
    {
        return $this->zip;
    }

    public function setZip(string $zip): void
    {
        $this->zip = $zip;
    }

    public function getFullAddress(): string
    {
        $data = [
            $this->line1,
            $this->line2,
            $this->city,
            $this->country,
            $this->state,
            $this->zip,
        ];

        return \implode(', ', \array_filter($data));
    }
}
