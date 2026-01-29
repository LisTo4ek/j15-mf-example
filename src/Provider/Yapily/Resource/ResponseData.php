<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

use App\Api\Validation\ContainsValidEnumValue;
use App\Provider\Yapily\Enum\YapilyStatus;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final class ResponseData
{
    #[Assert\NotBlank]
    protected ?string $paymentRequestId = null;

    #[Assert\NotBlank]
    protected ?string $userId = null;

    #[Assert\NotBlank]
    protected ?string $applicationUserId = null;

    #[Assert\NotBlank]
    protected ?string $applicationId = null;

    #[Assert\NotBlank]
    protected ?InstitutionIdentifiers $institutionIdentifiers = null;

    #[Assert\NotBlank]
    protected ?UserSettings $userSettings = null;

    #[Assert\NotBlank]
    protected ?string $redirectUrl = null;

    #[Assert\NotBlank]
    protected ?PaymentRequestDetails $paymentRequestDetails = null;

    #[Assert\Url(requireTld: true)]
    protected ?string $hostedUrl = null;

    protected ?string $authToken = null;

    #[Assert\NotBlank]
    protected ?string $createdAt = null;

    #[Assert\NotBlank]
    protected ?string $authorisationExpiresAt;

    #[ContainsValidEnumValue(YapilyStatus::class)]
    protected ?string $status = null;

    /**
     * @var array<Payment>|null
     */
    #[Assert\Valid]
    #[JMS\Type('array<' . Payment::class . '>')]
    protected ?array $payments = null;

    public function getPaymentRequestId(): string
    {
        return $this->paymentRequestId;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function getApplicationUserId(): string
    {
        return $this->applicationUserId;
    }

    public function getApplicationId(): string
    {
        return $this->applicationId;
    }

    public function getInstitutionIdentifiers(): InstitutionIdentifiers
    {
        return $this->institutionIdentifiers;
    }

    public function getUserSettings(): UserSettings
    {
        return $this->userSettings;
    }

    public function getRedirectUrl(): string
    {
        return $this->redirectUrl;
    }

    public function getPaymentRequestDetails(): PaymentRequestDetails
    {
        return $this->paymentRequestDetails;
    }

    public function getHostedUrl(): ?string
    {
        return $this->hostedUrl;
    }

    public function getAuthToken(): ?string
    {
        return $this->authToken;
    }

    /**
     * @throws \Exception
     */
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt ? new \DateTimeImmutable($this->createdAt) : null;
    }

    /**
     * @throws \Exception
     */
    public function getAuthorisationExpiresAt(): ?\DateTimeImmutable
    {
        return $this->authorisationExpiresAt ? new \DateTimeImmutable($this->authorisationExpiresAt) : null;
    }

    public function getStatus(): ?YapilyStatus
    {
        return $this->status ? YapilyStatus::from($this->status) : null;
    }

    /**
     * @return array<Payment>|null
     */
    public function getPayments(): ?array
    {
        return $this->payments;
    }

    public function getFirstPayment(): ?Payment
    {
        return $this->payments ? \reset($this->payments) : null;
    }
}
