<?php

declare(strict_types=1);

namespace App\Api\Request;

use JMS\Serializer\Annotation as JMS;

class ApiAdminRefundListRequest extends ApiListRequest
{
    /** @var array<string>|null */
    #[JMS\Type('array<string>')]
    protected ?array $ids = null;

    /** @var array<string>|null */
    #[JMS\Type('array<string>')]
    protected ?array $statuses = null;

    #[JMS\Type("DateTimeImmutable<'Y-m-d'>")]
    protected ?\DateTimeImmutable $dateFrom = null;

    #[JMS\Type("DateTimeImmutable<'Y-m-d'>")]
    protected ?\DateTimeImmutable $dateTo = null;

    protected ?string $customerId = null;

    protected ?string $externalId = null;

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

    public function getDateFrom(): ?\DateTimeImmutable
    {
        return $this->dateFrom;
    }

    public function getDateTo(): ?\DateTimeImmutable
    {
        return $this->dateTo;
    }

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }
}
