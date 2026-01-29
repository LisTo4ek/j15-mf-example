<?php

declare(strict_types=1);

namespace App\Provider\Amex\Response;

use App\Provider\Amex\Response\Resource\AmexPayment;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final class FetchTransactionsResponse extends AmexResponse
{
    #[Assert\NotBlank]
    protected string $id = '';

    #[Assert\NotBlank]
    protected string $status = '';

    #[Assert\PositiveOrZero]
    protected float $amount = -1.0;

    #[Assert\PositiveOrZero]
    protected float $totalAuthorizedAmount = -1.0;

    #[Assert\PositiveOrZero]
    protected float $totalCapturedAmount = -1.0;

    #[Assert\PositiveOrZero]
    protected float $totalRefundedAmount = -1.0;

    protected string $currency = '';

    /**
     * @var array<AmexPayment>
     */
    #[Assert\Valid]
    #[JMS\Type('array<' . AmexPayment::class . '>')]
    protected array $transaction = [];

    public function getId(): string
    {
        return $this->id;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getAmount(): float
    {
        return $this->amount;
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

    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * @return array<AmexPayment>
     */
    public function getTransactions(): array
    {
        return $this->transaction;
    }
}
