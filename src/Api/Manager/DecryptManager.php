<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Response\ApiAdminDecryptResponse;
use App\Domain\Decrypt\Message\DecryptMessage;
use App\Domain\Service\Crypto\CryptoConfig;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class DecryptManager
{
    public function __construct(
        private CryptoConfig $cryptoConfig,
        private MessageBusProcessor $processor,
    ) {
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    public function decrypt(string $hash): ApiAdminDecryptResponse
    {
        $message = DecryptMessage::create(
            \rawurldecode($hash),
            $this->cryptoConfig->provider
        );

        $result = $this->processor->dispatch($message);

        return $this->createApiAdminDecryptResponse($result);
    }

    private function createApiAdminDecryptResponse(
        ?string $plainText,
    ): ApiAdminDecryptResponse {
        if (!$plainText) {
            throw new NotFoundHttpException();
        }

        return new ApiAdminDecryptResponse($plainText);
    }
}
