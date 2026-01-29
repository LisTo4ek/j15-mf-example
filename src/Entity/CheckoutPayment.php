<?php

declare(strict_types=1);

namespace App\Entity;

use App\Domain\Checkout\Interfaces\CheckoutChargesHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutPaymentsHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutStatusHolderInterface;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\ClientVerificationStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Repository\CheckoutPayment\CheckoutPaymentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'checkout_payment')]
#[ORM\Entity(repositoryClass: CheckoutPaymentRepository::class)]
#[ORM\Index(name: 'IDX_PAYMENT_CARD_ID', columns: ['paymentCardId'])]
#[ORM\Index(name: 'IDX_PAYMENT_POINTS_ID', columns: ['paymentPointsId'])]
#[ORM\Index(name: 'IDX_PAYMENT_AFFIRM_ID', columns: ['paymentAffirmId'])]
#[ORM\Index(name: 'IDX_CHECKOUT_ID', columns: ['checkoutId'])]
#[ORM\Index(name: 'IDX_CREATED_FROM_PAYMENT_ID', columns: ['createdFromPaymentId'])]
#[ORM\UniqueConstraint(name: 'IDX_TOKEN', columns: ['token'])]
class CheckoutPayment implements
    CheckoutChargesHolderInterface,
    CheckoutStatusHolderInterface,
    CheckoutPaymentsHolderInterface
{
    #[ORM\Column(
        type: 'decimal',
        precision: 15,
        scale: 2,
        options: ['unsigned' => true]
    )]
    protected readonly float $amount;

    #[ORM\Column(
        type: 'string',
        length: 255,
        nullable: true
    )]
    protected ?string $token = null;

    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Checkout::class, inversedBy: 'payments')]
    #[ORM\JoinColumn(
        name: 'checkoutId',
        referencedColumnName: 'id',
        nullable: false
    )]
    private readonly Checkout $checkout;

    #[ORM\Column(
        type: 'string',
        enumType: PaymentOption::class
    )]
    private readonly PaymentOption $paymentOption;

    #[ORM\Column(
        type: 'string',
        enumType: CheckoutStatus::class
    )]
    private CheckoutStatus $status;

    #[ORM\ManyToOne(targetEntity: CheckoutPayment::class)]
    #[ORM\JoinColumn(name: 'createdFromPaymentId', referencedColumnName: 'id', nullable: true)]
    private readonly ?CheckoutPayment $createdFrom;

    #[ORM\ManyToOne(targetEntity: PaymentCard::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'paymentCardId', referencedColumnName: 'id', nullable: true)]
    private readonly ?PaymentCard $paymentCard;

    #[ORM\ManyToOne(targetEntity: PaymentPoints::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'paymentPointsId', referencedColumnName: 'id', nullable: true)]
    private readonly ?PaymentPoints $paymentPoints;

    #[ORM\ManyToOne(targetEntity: PaymentAffirm::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'paymentAffirmId', referencedColumnName: 'id', nullable: true)]
    private readonly ?PaymentAffirm $paymentAffirm;

    #[ORM\ManyToOne(targetEntity: PaymentVoucher::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'paymentVoucherId', referencedColumnName: 'id', nullable: true)]
    private readonly ?PaymentVoucher $paymentVoucher;

    #[ORM\ManyToOne(targetEntity: PaymentPromoCode::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'paymentPromoCodeId', referencedColumnName: 'id', nullable: true)]
    private readonly ?PaymentPromoCode $paymentPromoCode;

    /** @var Collection<int, CheckoutCharge> */
    #[ORM\OneToMany(targetEntity: CheckoutCharge::class, mappedBy: 'checkoutPayment', cascade: ['persist'])]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $charges;

    #[ORM\Column(
        type: 'string',
        nullable: true,
        enumType: ClientVerificationStatus::class,
        options: ['default' => null]
    )]
    private ?ClientVerificationStatus $clientVerification = null;

    #[ORM\Column(
        type: 'string',
        nullable: true,
        enumType: CardValidationStatus::class,
        options: ['default' => null]
    )]
    private ?CardValidationStatus $cardValidation = null;

    public function __construct(
        Checkout $checkout,
        PaymentOption $paymentOption,
        float $amount,
        ?CheckoutPayment $createdFrom = null,
        ?PaymentCard $paymentCard = null,
        ?PaymentPoints $paymentPoints = null,
        ?PaymentAffirm $paymentAffirm = null,
        ?PaymentVoucher $paymentVoucher = null,
        ?PaymentPromoCode $paymentPromoCode = null,
    ) {
        $this->checkout = $checkout;
        $this->checkout->addPayment($this);

        $this->status = CheckoutStatus::CREATED;
        $this->paymentOption = $paymentOption;
        $this->amount = $amount;
        $this->createdFrom = $createdFrom;
        $this->paymentCard = $paymentCard;
        $this->paymentPoints = $paymentPoints;
        $this->paymentAffirm = $paymentAffirm;
        $this->paymentVoucher = $paymentVoucher;
        $this->paymentPromoCode = $paymentPromoCode;
        $this->charges = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCheckout(): Checkout
    {
        return $this->checkout;
    }

    public function getPaymentOption(): PaymentOption
    {
        return $this->paymentOption;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): Currency
    {
        return $this->checkout->getCurrency();
    }

    public function getPaymentCard(): ?PaymentCard
    {
        return $this->paymentCard;
    }

    public function getPaymentPoints(): ?PaymentPoints
    {
        return $this->paymentPoints;
    }

    public function getPaymentAffirm(): ?PaymentAffirm
    {
        return $this->paymentAffirm;
    }

    public function getPaymentVoucher(): ?PaymentVoucher
    {
        return $this->paymentVoucher;
    }

    public function getPaymentPromoCode(): ?PaymentPromoCode
    {
        return $this->paymentPromoCode;
    }

    /**
     * @return Collection<int, CheckoutCharge>
     */
    public function getCharges(): Collection
    {
        return $this->charges;
    }

    public function addCharge(CheckoutCharge $charge): void
    {
        if (!$this->charges->contains($charge)) {
            $this->charges->add($charge);
        }
    }

    public function getStatus(): CheckoutStatus
    {
        return $this->status;
    }

    public function setStatus(CheckoutStatus $status): void
    {
        $this->status = $status;
    }

    public function setClientVerification(?ClientVerificationStatus $clientVerification): void
    {
        $this->clientVerification = $clientVerification;
    }

    public function getClientVerification(): ?ClientVerificationStatus
    {
        return $this->clientVerification;
    }

    public function getCardValidation(): ?CardValidationStatus
    {
        return $this->cardValidation;
    }

    public function setCardValidation(?CardValidationStatus $cardValidation): void
    {
        $this->cardValidation = $cardValidation;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): void
    {
        $this->token = $token;
    }

    public function getCreatedFrom(): ?CheckoutPayment
    {
        return $this->createdFrom;
    }

    /**
     * @return Collection<int, CheckoutPayment>
     */
    public function getPayments(): Collection
    {
        $newCollection = new ArrayCollection();
        $newCollection->add($this);

        return $newCollection;
    }
}
