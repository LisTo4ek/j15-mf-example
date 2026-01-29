<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

class StripePaymentIntentMetadata
{
    #[JMS\SerializedName('merchant_transaction_id')]
    protected ?string $merchantTransactionId = null;

    #[JMS\SerializedName('capture_transaction_id')]
    protected ?string $captureTransactionId = null;

    public function getMerchantTransactionId(): ?string
    {
        return $this->merchantTransactionId;
    }

    public function getCaptureTransactionId(): ?string
    {
        return $this->captureTransactionId;
    }
}
