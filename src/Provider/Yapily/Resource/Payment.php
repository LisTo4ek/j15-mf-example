<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class Payment
{
    protected ?string $paymentId = null;

    #[Assert\NotBlank]
    protected ?string $hostedPaymentId = null;

    protected ?string $consentId = null;

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?InstitutionIdentifiers $institutionIdentifiers = null;

    /**
     * @var array<Phase>|null
     */
    #[Assert\Valid]
    #[JMS\Type('array<' . Phase::class . '>')]
    protected ?array $phases = null;

    /** @var array<StatusDetails>|null */
    #[Assert\Valid]
    #[Assert\NotNull]
    #[JMS\Type('array<' . StatusDetails::class . '>')]
    protected ?array $statusDetails = null;

    #[Assert\NotBlank]
    protected ?string $paymentIdempotencyId = null;

    #[Assert\NotBlank]
    protected ?string $reference = null;

    #[Assert\NotBlank]
    protected ?string $contextType = null;

    #[Assert\NotBlank]
    protected ?string $type = null;

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?Payee $payee = null;

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?Amount $amount = null;

    public function getPaymentId(): ?string
    {
        return $this->paymentId;
    }

    public function getHostedPaymentId(): string
    {
        return $this->hostedPaymentId;
    }

    public function getConsentId(): ?string
    {
        return $this->consentId;
    }

    public function getInstitutionIdentifiers(): InstitutionIdentifiers
    {
        return $this->institutionIdentifiers;
    }

    /**
     * @return array<Phase>
     */
    public function getPhases(): array
    {
        return $this->phases;
    }

    /**
     * @return array<StatusDetails>
     */
    public function getStatusDetails(): array
    {
        return $this->statusDetails ?? [];
    }

    public function getLastStatusDetails(): ?StatusDetails
    {
        return $this->statusDetails ? \end($this->statusDetails) : null;
    }

    public function getPaymentIdempotencyId(): string
    {
        return $this->paymentIdempotencyId;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function getContextType(): string
    {
        return $this->contextType;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getPayee(): Payee
    {
        return $this->payee;
    }

    public function getAmount(): Amount
    {
        return $this->amount;
    }
}
