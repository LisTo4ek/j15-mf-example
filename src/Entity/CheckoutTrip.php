<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_trip')]
#[ORM\Entity]
class CheckoutTrip
{
    #[ORM\Id]
    #[ORM\OneToOne(targetEntity: Checkout::class, inversedBy: 'trip')]
    #[ORM\JoinColumn(name: 'checkoutId', referencedColumnName: 'id')]
    private readonly Checkout $checkout;

    /** @var Collection<int, CheckoutTripSegment> */
    #[ORM\OneToMany(
        targetEntity: CheckoutTripSegment::class,
        mappedBy: 'checkoutTrip',
        cascade: ['persist'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $tripSegments;

    public function __construct(
        Checkout $checkout
    ) {
        $this->checkout = $checkout;
        $this->tripSegments = new ArrayCollection();
    }

    public function getCheckout(): Checkout
    {
        return $this->checkout;
    }

    /**
     * @return Collection<int, CheckoutTripSegment>
     */
    public function getSegments(): Collection
    {
        return $this->tripSegments;
    }

    public function addSegment(CheckoutTripSegment $segment): void
    {
        if (!$this->tripSegments->contains($segment)) {
            $this->tripSegments->add($segment);
        }
    }
}
