<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;
use App\Service\InMemoryStorage\InMemoryProperty;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'payment_card')]
#[ORM\Entity(readOnly: true)]
class PaymentCard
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
    private readonly string $cardholderName;

    #[ORM\Column(
        type: 'string',
        enumType: CryptoProvider::class,
    )]
    private CryptoProvider $cryptoProvider;

    #[ORM\Column(
        type: 'text'
    )]
    private readonly string $numberHash;

    #[ORM\Column(
        type: 'text'
    )]
    private readonly string $expMonthHash;

    #[ORM\Column(
        type: 'text'
    )]
    private readonly string $expYearHash;

    // This field will be removed in the future.
    #[ORM\Column(
        type: 'text',
        nullable: true,
    )]
    private readonly ?string $tokenHash;

    #[InMemoryProperty]
    private ?string $cvvHash = null;

    #[ORM\Column(
        type: 'string',
        length: 255,
        enumType: CardBrand::class,
        options: ['default' => CardBrand::UNKNOWN]
    )]
    private readonly CardBrand $brand;

    #[ORM\Column(
        type: 'string',
        length: 255,
        options: ['default' => '']
    )]
    private readonly string $last4Digits;

    public function __construct(
        string $cardholderName,
        string $numberHash,
        string $expMonthHash,
        string $expYearHash,
        string $cvvHash,
        CardBrand $brand,
        string $last4Digits,
        CryptoProvider $cryptoProvider,
    ) {
        $this->cardholderName = $cardholderName;
        $this->numberHash = $numberHash;
        $this->expMonthHash = $expMonthHash;
        $this->expYearHash = $expYearHash;
        $this->tokenHash = $cvvHash;
        $this->brand = $brand;
        $this->last4Digits = $last4Digits;
        $this->cryptoProvider = $cryptoProvider;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCardholderName(): string
    {
        return $this->cardholderName;
    }

    public function getCryptoProvider(): CryptoProvider
    {
        return $this->cryptoProvider;
    }

    public function getNumberHash(): string
    {
        return $this->numberHash;
    }

    public function getExpMonthHash(): string
    {
        return $this->expMonthHash;
    }

    public function getExpYearHash(): string
    {
        return $this->expYearHash;
    }

    public function getCvvHash(): string
    {
        return $this->cvvHash ?? $this->tokenHash ?? '';
    }

    public function setCvvHash(?string $cvvHash): void
    {
        $this->cvvHash = $cvvHash;
    }

    public function getBrand(): CardBrand
    {
        return $this->brand;
    }

    public function getLast4Digits(): string
    {
        return $this->last4Digits;
    }

    public function getInfo(): string
    {
        return \sprintf(
            '%s ***%s %s',
            $this->brand->value,
            $this->last4Digits,
            $this->cardholderName,
        );
    }
}
