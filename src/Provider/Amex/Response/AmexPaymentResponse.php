<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response;

use App\Provider\Amex\Response\Resource\AmexPaymentInterface;
use App\Provider\Amex\Response\Resource\AmexTransaction;
use App\Provider\Amex\Response\Resource\Order;
use App\Provider\Amex\Response\Resource\Response;
use App\Provider\Amex\Response\Resource\SourceOfFunds;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class AmexPaymentResponse extends AmexResponse implements AmexPaymentInterface
{
    #[Assert\NotBlank]
    protected string $merchant = '';

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?Order $order = null;

    #[Assert\Valid]
    protected ?Response $response = null;

    #[Assert\Valid]
    protected ?SourceOfFunds $sourceOfFunds = null;

    #[Assert\NotBlank]
    #[JMS\SerializedName('timeOfLastUpdate')]
    protected string $updatedAt;

    #[Assert\NotBlank]
    #[JMS\SerializedName('timeOfRecord')]
    protected string $createdAt;

    #[Assert\NotBlank]
    #[Assert\Valid]
    protected ?AmexTransaction $transaction = null;

    public function getMerchant(): string
    {
        return $this->merchant;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function getResponse(): ?Response
    {
        return $this->response;
    }

    public function getSourceOfFunds(): ?SourceOfFunds
    {
        return $this->sourceOfFunds;
    }

    /**
     * @throws \Exception
     */
    public function getUpdatedAt(): \DateTimeImmutable
    {
        return new \DateTimeImmutable($this->updatedAt);
    }

    /**
     * @throws \Exception
     */
    public function getCreatedAt(): \DateTimeImmutable
    {
        return new \DateTimeImmutable($this->createdAt);
    }

    public function getTransaction(): ?AmexTransaction
    {
        return $this->transaction;
    }
}
