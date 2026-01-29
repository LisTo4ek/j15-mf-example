<?php

declare(strict_types=1);

namespace App\Service\GeoService;

use App\Entity\Enum\Country;
use App\Service\Cache\CacheTrait;
use App\Service\GeoService\Builder\GeoServiceHttpRequestBuilder;
use App\Service\GeoService\Builder\GeoServiceResponseBuilder;
use App\Service\GeoService\Log\GeoServiceApiLog;
use App\Service\GeoService\Request\GeoAirportInfoRequest;
use App\Service\GeoService\Response\GeoAirportInfoResponse;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;
use Psr\Cache\CacheException;

class GeoService extends ProviderService implements GeoServiceInterface
{
    use CacheTrait;

    private const string NS_AIRPORT_INFO = 'ps-geo-airport-%s';
    private const int AIRPORT_CACHE_TTL = 604800;

    public function __construct(
        private readonly GeoServiceConfig $config,
        private readonly ExceptionLogger $exceptionLogger,
        GeoServiceHttpRequestBuilder $httpRequestBuilder,
        GeoServiceResponseBuilder $responseBuilder,
        GeoServiceApiLog $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, null);
    }

    /**
     * @throws CacheException
     */
    public function getCountryByAirportIata(string $iata): ?Country
    {
        $key = \sprintf(self::NS_AIRPORT_INFO, $iata);

        $isoCountry = $this->getWithCacheLocal(
            $key,
            function () use ($iata) {
                $response = $this->doAirportInfoRequest($iata);
                if (!$response) {
                    return [null, null];
                }

                return [$response->getIsoCountry(), self::AIRPORT_CACHE_TTL];
            }
        );

        return $isoCountry
            ? \is_string($isoCountry)
                ? Country::tryFrom($isoCountry)
                : $isoCountry
            : null;
    }

    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        return $this->config->host;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }

    private function doAirportInfoRequest(string $iataCode): ?GeoAirportInfoResponse
    {
        $request = new GeoAirportInfoRequest($iataCode);

        try {
            /** @var GeoAirportInfoResponse $response */
            $response = $this->send($request);
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return null;
        }

        return $response;
    }
}
