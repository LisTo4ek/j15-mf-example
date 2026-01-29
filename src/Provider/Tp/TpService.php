<?php

declare(strict_types=1);

namespace App\Provider\Tp;

use App\Provider\Common\Exception\ProviderException;
use App\Provider\Tp\Http\TpClient;
use App\Provider\Tp\Request\TpQueryRequest;
use App\Provider\Tp\Response\TpResponse;
use App\Service\Log\ExceptionLogger;

class TpService implements TpQueryInterface
{
    public function __construct(
        private readonly TpClient $client,
        private readonly ExceptionLogger $logger,
    ) {
    }

    public function query(TpQueryRequest $request): ?TpResponse
    {
        try {
            return $this->client->send($request);
        } catch (ProviderException $e) {
            $this->logger->error($e);

            return null;
        }
    }
}
