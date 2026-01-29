<?php

declare(strict_types=1);

namespace App\Service\AuthService;

use App\Service\AuthService\Builder\AuthHttpRequestBuilder;
use App\Service\AuthService\Builder\AuthResponseBuilder;
use App\Service\AuthService\Dto\AuthTokenInfoDto;
use App\Service\AuthService\Log\AuthApiLogger;
use App\Service\AuthService\Request\AuthTokenCreateRequest;
use App\Service\AuthService\Request\AuthTokenInfoRequest;
use App\Service\AuthService\Response\AuthTokenCreateResponse;
use App\Service\AuthService\Response\AuthTokenInfoResponse;
use App\Service\AuthService\Response\Resource\AuthScope;
use App\Service\Cache\CacheTrait;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\Exception\ProviderException;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;

class AuthService extends ProviderService
{
    use CacheTrait;

    private const string NS_TOKEN_INFO = 'ps-as-token-%s';
    private const string NS_SESSION_TOKEN = 'ps-as-session';
    private const int TTL_LAG = 60;

    public function __construct(
        private readonly AuthConfig $config,
        private readonly ExceptionLogger $exceptionLogger,
        AuthHttpRequestBuilder $httpRequestBuilder,
        AuthResponseBuilder $responseBuilder,
        AuthApiLogger $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, null);
    }

    public function getTokenInfo(string $token): ?AuthTokenInfoDto
    {
        $key = \sprintf(self::NS_TOKEN_INFO, $token);

        try {
            return $this->getWithCache(
                $key,
                function () use ($token): array {
                    $dto = $this->doTokenInfoRequest($token);
                    if (!$dto) {
                        return [null, null];
                    }

                    return [$dto, $dto->ttl];
                }
            );
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return null;
        }
    }

    public function getSessionToken(): ?string
    {
        try {
            return $this->getWithCache(
                self::NS_SESSION_TOKEN,
                function () {
                    [$token, $ttl] = $this->doAuthenticate();

                    return [$token, $ttl - self::TTL_LAG];
                }
            );
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return null;
        }
    }

    protected function doTokenInfoRequest(string $token): ?AuthTokenInfoDto
    {
        $request = new AuthTokenInfoRequest($token);

        try {
            /** @var AuthTokenInfoResponse $response */
            $response = $this->send($request);
        } catch (ProviderException $e) {
            $this->exceptionLogger->error($e);

            return null;
        }

        // Note: Token Info returns in ExpiresIn timestamp instead of TTL.
        $ttl = \max(0, $response->getExpiresIn() - time());

        return AuthTokenInfoDto::create(
            $response->getAccessToken(),
            $response->getClientId(),
            \array_map(static fn(AuthScope $scope): string => $scope->getId(), $response->getScopes()),
            $ttl
        );
    }

    /**
     * @return array{0:string, 1: int}|null
     */
    protected function doAuthenticate(): ?array
    {
        $request = new AuthTokenCreateRequest(
            AuthConfig::GRANT_TYPE,
            $this->config->clientId,
            $this->config->clientSecret,
        );

        try {
            /** @var AuthTokenCreateResponse $response */
            $response = $this->send($request);
        } catch (ProviderException $e) {
            $this->exceptionLogger->error($e);

            return null;
        }

        return [
            $response->getAccessToken(),
            $response->getExpiresIn(),
        ];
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
