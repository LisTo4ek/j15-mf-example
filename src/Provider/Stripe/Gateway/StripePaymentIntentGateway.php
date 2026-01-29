<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Gateway;

use App\Provider\Stripe\Message\PaymentIntent\AuthorizeRequest;
use App\Provider\Stripe\Message\PaymentIntent\CaptureRequest;
use App\Provider\Stripe\Message\PaymentIntent\PurchaseRequest;
use App\Provider\Stripe\Message\PaymentIntent\RefundRequest;
use App\Provider\Stripe\Message\PaymentIntent\SearchRequest;
use Omnipay\Stripe\PaymentIntentsGateway;

class StripePaymentIntentGateway extends PaymentIntentsGateway
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function authorize(array $parameters = []): AuthorizeRequest
    {
        $request = $this->createRequest(AuthorizeRequest::class, $parameters);

        if (!$request instanceof AuthorizeRequest) {
            throw new \UnexpectedValueException('Request is not an instance of AuthorizeRequest');
        }

        return $request;
    }

    /**
     * @param array<string, mixed> $parameters
     *
     * @phpstan-ignore-next-line
     */
    public function purchase(array $parameters = []): PurchaseRequest
    {
        $request = $this->createRequest(PurchaseRequest::class, $parameters);

        if (!$request instanceof PurchaseRequest) {
            throw new \UnexpectedValueException('Request is not an instance of PurchaseRequest');
        }

        return $request;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function capture(array $parameters = []): CaptureRequest
    {
        $request = $this->createRequest(CaptureRequest::class, $parameters);

        if (!$request instanceof CaptureRequest) {
            throw new \UnexpectedValueException('Request is not an instance of CaptureRequest');
        }

        return $request;
    }

    /**
     * @param array<string, mixed> $parameters
     *
     * @phpstan-ignore-next-line
     */
    public function refund(array $parameters = []): RefundRequest
    {
        $request = $this->createRequest(RefundRequest::class, $parameters);
        if (!$request instanceof RefundRequest) {
            throw new \UnexpectedValueException('Request is not an instance of RefundRequest');
        }

        return $request;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function search(array $parameters = []): SearchRequest
    {
        $request = $this->createRequest(SearchRequest::class, $parameters);

        if (!$request instanceof SearchRequest) {
            throw new \UnexpectedValueException('Request is not an instance of SearchRequest');
        }

        return $request;
    }
}
