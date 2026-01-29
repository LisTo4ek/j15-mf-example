<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Message\PaymentIntent;

use Omnipay\Stripe\Message\PaymentIntents\CaptureRequest as OmnipayCaptureRequest;

final class CaptureRequest extends OmnipayCaptureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        $data = parent::getData();

        return $this->configureMetadata($data);
    }

    public function setCaptureTransactionId(?string $value): self
    {
        return $this->setParameter('captureTransactionId', $value);
    }

    public function getCaptureTransactionId(): ?string
    {
        return $this->getParameter('captureTransactionId');
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function configureMetadata(array $data): array
    {
        if ($this->getCaptureTransactionId()) {
            $data['metadata'] = [
                'capture_transaction_id' => $this->getCaptureTransactionId(),
            ];
        }

        return $data;
    }
}
