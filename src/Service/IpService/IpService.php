<?php

declare(strict_types=1);

namespace App\Service\IpService;

use App\Entity\Enum\Country;
use App\Service\Cache\CacheTrait;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\IpService\Builder\IpServiceResponseBuilder;
use App\Service\IpService\Log\IpServiceApiLog;
use App\Service\IpService\Request\IpServiceIpInfoRequest;
use App\Service\IpService\Response\IpServiceIpInfoResponse;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;
use Psr\Cache\CacheException;

class IpService extends ProviderService implements IpServiceInterface
{
    use CacheTrait;

    private const string NS_IP_INFO = 'ps-ip-info-%s';
    private const int IP_CACHE_TTL = 86400;

    public function __construct(
        private readonly IpServiceConfig $config,
        private readonly ExceptionLogger $exceptionLogger,
        HttpRequestBuilder $httpRequestBuilder,
        IpServiceResponseBuilder $responseBuilder,
        IpServiceApiLog $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, null);
    }

    /**
     * @throws CacheException
     */
    public function getCountryByIp(string $ip): ?Country
    {
        $key = \sprintf(self::NS_IP_INFO, $ip);

        $countryCode = $this->getWithCacheLocal(
            $key,
            function () use ($ip) {
                $response = $this->doIpInfoRequest($ip);
                if (!$response) {
                    return [null, null];
                }

                return [$response->getCountryCode(), self::IP_CACHE_TTL];
            }
        );

        return $countryCode
            ? \is_string($countryCode)
                ? Country::tryFrom($countryCode)
                : $countryCode
            : null;
    }

    protected function doIpInfoRequest(string $ip): ?IpServiceIpInfoResponse
    {
        $request = new IpServiceIpInfoRequest($ip, $this->config->accessKey);

        try {
            if (!$this->config->accessKey) {
                throw new \InvalidArgumentException('IP-Service: Access key is required.');
            }

            /** @var IpServiceIpInfoResponse $response */
            $response = $this->send($request);
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return null;
        }

        return $response;
    }

    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        return $this->config->host;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }
}
