<?php

declare(strict_types=1);

namespace App\Service\UserService;

use App\Service\Cache\CacheTrait;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\Exception\ProviderException;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;
use App\Service\Provider\Response\ProviderResponseInterface;
use App\Service\UserService\Builder\UserServiceRequestBuilder;
use App\Service\UserService\Builder\UserServiceResponseBuilder;
use App\Service\UserService\Log\UserServiceApiLogger;
use App\Service\UserService\Request\UserProfileRequest;
use App\Service\UserService\Response\UserProfileResponse;

class UserService extends ProviderService
{
    use CacheTrait;

    private const string NS_TOKEN_INFO = 'ps-us-token-%s';
    private const int TTL = 5 * 60;

    public function __construct(
        private readonly UserServiceConfig $config,
        private readonly ExceptionLogger $exceptionLogger,
        UserServiceRequestBuilder $httpRequestBuilder,
        UserServiceResponseBuilder $responseBuilder,
        UserServiceApiLogger $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, null);
    }

    public function getUserProfile(string $token): ?UserProfileResponse
    {
        $key = \sprintf(self::NS_TOKEN_INFO, $token);

        try {
            return $this->getWithCache(
                $key,
                function () use ($token): array {
                    $response = $this->doUserProfileRequest($token);

                    return [$response, self::TTL];
                }
            );
        } catch (ProviderException $e) {
            if ($e->getCode() < 200 || $e->getCode() >= 500) {
                $this->exceptionLogger->error($e);
            }
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);
        }

        return null;
    }

    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        return $this->config->host;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }

    /**
     * @returns UserProfileResponse
     *
     * @throws ProviderException
     */
    private function doUserProfileRequest(string $accessToken): ProviderResponseInterface
    {
        $request = new UserProfileRequest($accessToken);

        return $this->send($request);
    }
}
