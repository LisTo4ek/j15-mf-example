<?php

declare(strict_types=1);

namespace App\Api\Request;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class ApiAdminCheckoutListRequest extends ApiListRequest
{
    /** @var array<string>|null */
    #[JMS\Type('array<string>')]
    protected ?array $ids = null;

    /** @var array<string>|null */
    #[JMS\Type('array<string>')]
    protected ?array $statuses = null;

    #[Assert\Date]
    protected ?string $dateFrom = null;

    #[Assert\Date]
    protected ?string $dateTo = null;

    #[Assert\DateTime]
    protected ?string $createdFrom = null;

    #[Assert\DateTime]
    protected ?string $createdTo = null;

    protected ?string $customerId = null;

    protected ?string $externalId = null;

    /** @var array<string>|null */
    #[JMS\Type('array<string>')]
    protected ?array $providers = null;

    protected ?string $currency = null;

    /** @var array<string>|null */
    #[JMS\Type('array<string>')]
    protected ?array $paymentOptions = null;

    protected ?string $flowType = null;

    protected ?string $refId = null;

    protected ?string $customerExternalId = null;

    protected ?string $search = null;

    /**
     * @return array<string>|null
     */
    public function getIds(): ?array
    {
        return $this->ids;
    }

    /**
     * @return array<string>|null
     */
    public function getStatuses(): ?array
    {
        return $this->statuses;
    }

    /**
     * @throws \Exception
     */
    public function getDateFrom(): ?\DateTimeImmutable
    {
        return $this->dateFrom ? new \DateTimeImmutable($this->dateFrom) : null;
    }

    /**
     * @throws \Exception
     */
    public function getDateTo(): ?\DateTimeImmutable
    {
        return $this->dateTo ? new \DateTimeImmutable($this->dateTo) : null;
    }

    /**
     * @throws \Exception
     */
    public function getCreatedFrom(): ?\DateTimeImmutable
    {
        return $this->createdFrom ? new \DateTimeImmutable($this->createdFrom) : null;
    }

    /**
     * @throws \Exception
     */
    public function getCreatedTo(): ?\DateTimeImmutable
    {
        return $this->createdTo ? new \DateTimeImmutable($this->createdTo) : null;
    }

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    /**
     * @return array<string>|null
     */
    public function getProviders(): ?array
    {
        return $this->providers;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    /**
     * @return array<string>|null
     */
    public function getPaymentOptions(): ?array
    {
        return $this->paymentOptions;
    }

    public function getFlowType(): ?string
    {
        return $this->flowType;
    }
}
