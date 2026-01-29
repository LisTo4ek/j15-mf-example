<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Gateway;

use App\Provider\TotalProcessing\Message\AuthorizeRequest;
use App\Provider\TotalProcessing\Message\CaptureRequest;
use App\Provider\TotalProcessing\Message\FetchTransactionRequest;
use App\Provider\TotalProcessing\Message\PurchaseRequest;
use App\Provider\TotalProcessing\Message\RefundRequest;
use App\Provider\TotalProcessing\Message\ServerNotifyRequest;
use App\Provider\TotalProcessing\Message\ThreeDSecureRequest;
use App\Provider\TotalProcessing\Message\VoidRequest;
use Omnipay\Common\Message\AbstractRequest;
use Omnipay\Oppwa\Gateway;

final class TotalProcessingGateway extends Gateway
{
    /**
     * @param array<string, mixed> $options
     */
    public function threeDSecure(array $options = []): AbstractRequest
    {
        return $this->createRequest(ThreeDSecureRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function authorize(array $options = []): AbstractRequest
    {
        return $this->createRequest(AuthorizeRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function capture(array $options = []): AbstractRequest
    {
        return $this->createRequest(CaptureRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function purchase(array $options = []): AbstractRequest
    {
        return $this->createRequest(PurchaseRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function completeAuthorize(array $options = []): AbstractRequest
    {
        return $this->createRequest(FetchTransactionRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function completePurchase(array $options = []): AbstractRequest
    {
        return $this->createRequest(FetchTransactionRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function refund(array $options = []): AbstractRequest
    {
        return $this->createRequest(RefundRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function void(array $options = []): AbstractRequest
    {
        return $this->createRequest(VoidRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function acceptNotification(array $options = []): AbstractRequest
    {
        return $this->createRequest(ServerNotifyRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function fetchTransaction(array $options = []): AbstractRequest
    {
        return $this->createRequest(FetchTransactionRequest::class, $options);
    }
}
