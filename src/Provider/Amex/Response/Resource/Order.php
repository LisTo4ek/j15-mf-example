<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final class Order
{
    protected string $authenticationStatus = '';

    #[JMS\SerializedName('creationTime')]
    protected string $createdAt;

    protected string $currency = '';

    #[Assert\NotBlank]
    protected string $id = '';

    #[JMS\SerializedName('lastUpdatedTime')]
    protected string $updatedAt;

    protected string $merchantCategoryCode = '';

    protected string $status = '';

    #[Assert\PositiveOrZero]
    protected float $totalAuthorizedAmount = -1.0;

    #[Assert\PositiveOrZero]
    protected float $totalCapturedAmount = -1.0;

    #[Assert\PositiveOrZero]
    protected float $totalRefundedAmount = -1.0;

    public function getAuthenticationStatus(): string
    {
        return $this->authenticationStatus;
    }

    /**
     * @throws \Exception
     */
    public function getCreatedAt(): \DateTimeImmutable
    {
        return new \DateTimeImmutable($this->createdAt);
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @throws \Exception
     */
    public function getUpdatedAt(): \DateTimeImmutable
    {
        return new \DateTimeImmutable($this->updatedAt);
    }

    public function getMerchantCategoryCode(): string
    {
        return $this->merchantCategoryCode;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotalAuthorizedAmount(): float
    {
        return $this->totalAuthorizedAmount;
    }

    public function getTotalCapturedAmount(): float
    {
        return $this->totalCapturedAmount;
    }

    public function getTotalRefundedAmount(): float
    {
        return $this->totalRefundedAmount;
    }
}
