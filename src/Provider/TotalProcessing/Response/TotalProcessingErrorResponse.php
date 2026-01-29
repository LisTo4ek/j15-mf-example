<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response;

use App\Provider\TotalProcessing\Response\Resource\ErrorResult;

class TotalProcessingErrorResponse extends TotalProcessingResponse
{
    protected ?string $id = null;

    protected ?string $merchantTransactionId = null;

    protected ?ErrorResult $result = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getMerchantTransactionId(): ?string
    {
        return $this->merchantTransactionId;
    }

    public function getResult(): ?ErrorResult
    {
        return $this->result;
    }

    public function getPaymentType(): string
    {
        return 'unknown';
    }
}
