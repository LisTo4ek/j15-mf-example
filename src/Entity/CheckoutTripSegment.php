<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_trip_segment')]
#[ORM\Entity(readOnly: true)]
#[ORM\Index(name: 'IDX_CHECKOUT_TRIP_ID', columns: ['checkoutTripId'])]
class CheckoutTripSegment
{
    #[ORM\Column(
        type: 'datetime_immutable',
        nullable: false
    )]
    protected readonly \DateTimeImmutable $departureAt;

    #[ORM\Column(
        type: 'string',
        length: 3,
        nullable: false,
        options: ['fixed' => true]
    )]
    protected readonly string $origin;

    #[ORM\Column(
        type: 'string',
        length: 3,
        nullable: false,
        options: ['fixed' => true]
    )]
    protected readonly string $destination;

    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CheckoutTrip::class, inversedBy: 'tripSegments')]
    #[ORM\JoinColumn(
        name: 'checkoutTripId',
        referencedColumnName: 'checkoutId',
        nullable: false
    )]
    private CheckoutTrip $checkoutTrip;

    public function __construct(
        CheckoutTrip $checkoutTrip,
        \DateTimeImmutable $departureAt,
        string $origin,
        string $destination
    ) {
        $this->checkoutTrip = $checkoutTrip;
        $this->checkoutTrip->addSegment($this);

        $this->departureAt = $departureAt;
        $this->origin = $origin;
        $this->destination = $destination;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTrip(): CheckoutTrip
    {
        return $this->checkoutTrip;
    }

    public function getDepartureAt(): \DateTimeImmutable
    {
        return $this->departureAt;
    }

    public function getOrigin(): string
    {
        return $this->origin;
    }

    public function getDestination(): string
    {
        return $this->destination;
    }
}
