<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\AuthService;

use App\Security\Entity\Scope;
use App\Service\AuthService\AuthConfig;
use App\Service\AuthService\AuthService;
use App\Service\AuthService\Builder\AuthHttpRequestBuilder;
use App\Service\AuthService\Builder\AuthResponseBuilder;
use App\Service\AuthService\Dto\AuthTokenInfoDto;
use App\Service\AuthService\Log\AuthApiLogger;
use App\Service\AuthService\Response\AuthTokenCreateResponse;
use App\Service\AuthService\Response\AuthTokenInfoResponse;
use App\Service\AuthService\Response\Resource\AuthScope;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Http\HttpClientInterface;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Exception\ProviderException;
use App\Tests\Helpers\ReflectionPropertyHelper;
use GuzzleHttp\Promise\FulfilledPromise;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Uid\Uuid;

final class AuthServiceTest extends TestCase
{
    private ?AuthConfig $config = null;
    private ExceptionLogger|MockObject|null $exceptionLogger = null;
    private AuthHttpRequestBuilder|MockObject|null $httpRequestBuilder = null;
    private AuthResponseBuilder|MockObject|null $responseBuilder = null;
    private AuthApiLogger|MockObject|null $logger = null;
    private HttpClientFactoryInterface|MockObject|null $clientFactory = null;
    private CacheItemPoolInterface|MockObject|null $cache = null;

    /**
     * @throws \Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->config = new AuthConfig('', '', '');
        $this->cache = self::createMock(CacheItemPoolInterface::class);
        $this->exceptionLogger = self::createMock(ExceptionLogger::class);
        $this->httpRequestBuilder = self::createMock(AuthHttpRequestBuilder::class);
        $this->responseBuilder = self::createMock(AuthResponseBuilder::class);
        $this->logger = self::createMock(AuthApiLogger::class);
        $this->clientFactory = self::createMock(HttpClientFactoryInterface::class);
    }

    protected function tearDown(): void
    {
        $this->config = null;
        $this->cache = null;
        $this->exceptionLogger = null;
        $this->httpRequestBuilder = null;
        $this->responseBuilder = null;
        $this->logger = null;
        $this->clientFactory = null;

        parent::tearDown();
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getTokenInfoWhenTokenInCacheWillReturnCachedTokenInfo(): void
    {
        $dto = AuthTokenInfoDto::create('some_token', 'soe_client', [], 100);

        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(true);

        $cacheItem->method('get')
            ->willReturn($dto);

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::never())
            ->method('send');

        $this->clientFactory->method('create')
            ->willReturn($client);

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getTokenInfo('some_token');

        self::assertEquals($dto, $result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getTokenInfoWhenTokenInNotCacheWillReturnGetInfoFromAuthService(): void
    {
        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(false);

        $cacheItem->expects(self::never())
            ->method('get');

        $cacheItem->expects(self::once())
            ->method('set')
            ->with(self::isInstanceOf(AuthTokenInfoDto::class))
            ->willReturn($cacheItem);

        $cacheItem->expects(self::once())
            ->method('expiresAfter')
            ->willReturn($cacheItem);

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $requestInterface = self::createMock(RequestInterface::class);
        $this->httpRequestBuilder->expects(self::once())
            ->method('build')
            ->willReturn($requestInterface);

        $httpResponse = self::createMock(ResponseInterface::class);
        $httpResponse->method('getStatusCode')
            ->willReturn(200);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::once())
            ->method('sendAsync')
            ->with($requestInterface)
            ->willReturn(new FulfilledPromise($httpResponse));

        $this->responseBuilder->expects(self::once())
            ->method('build')
            ->willReturn(
                $this->createAuthTokenInfoResponse(
                    (new \DateTimeImmutable())->add(new \DateInterval('P1D'))
                )
            );

        $this->clientFactory->method('create')
            ->willReturn($client);

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getTokenInfo('some_token');

        self::assertInstanceOf(AuthTokenInfoDto::class, $result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getTokenInfoWhenAuthClientThrowExceptionWillReturnAndWriteLogNull(): void
    {
        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(false);

        $cacheItem->expects(self::never())
            ->method('get');

        $cacheItem->expects(self::never())
            ->method('set');

        $cacheItem->expects(self::never())
            ->method('expiresAfter');

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $requestInterface = self::createMock(RequestInterface::class);
        $this->httpRequestBuilder->expects(self::once())
            ->method('build')
            ->willReturn($requestInterface);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::once())
            ->method('sendAsync')
            ->with($requestInterface)
            ->willThrowException(new \Exception('some_error'));

        $this->clientFactory->method('create')
            ->willReturn($client);

        $this->exceptionLogger->expects(self::once())
            ->method('error')
            ->with(self::isInstanceOf(ProviderException::class));

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getTokenInfo('some_token');

        self::assertNull($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getTokenInfoWhenAuthClientReturnExpiredTokenWillReturnNull(): void
    {
        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(false);

        $cacheItem->expects(self::never())
            ->method('get');

        $cacheItem->expects(self::never())
            ->method('set');

        $cacheItem->expects(self::never())
            ->method('expiresAfter');

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $requestInterface = self::createMock(RequestInterface::class);
        $this->httpRequestBuilder->expects(self::once())
            ->method('build')
            ->willReturn($requestInterface);

        $httpResponse = self::createMock(ResponseInterface::class);
        $httpResponse->method('getStatusCode')
            ->willReturn(400);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::once())
            ->method('sendAsync')
            ->with($requestInterface)
            ->willReturn(new FulfilledPromise($httpResponse));

        $this->clientFactory->method('create')
            ->willReturn($client);

        $this->exceptionLogger->expects(self::once())
            ->method('error')
            ->with(self::isInstanceOf(ProviderException::class));

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getTokenInfo('some_token');

        self::assertNull($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getSessionTokenWhenTokenInCacheWillReturnCachedToken(): void
    {
        $token = Uuid::v6()->toRfc4122();

        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(true);

        $cacheItem->method('get')
            ->willReturn($token);

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::never())
            ->method('sendAsync');

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getSessionToken();

        self::assertEquals($token, $result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getSessionTokenWhenTokenInNotCacheWillReturnGetInfoFromAuthService(): void
    {
        $token = Uuid::v6()->toRfc4122();

        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(false);

        $cacheItem->expects(self::never())
            ->method('get');

        $cacheItem->expects(self::once())
            ->method('set')
            ->with($token)
            ->willReturn($cacheItem);

        $cacheItem->expects(self::once())
            ->method('expiresAfter')
            ->willReturn($cacheItem);

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $requestInterface = self::createMock(RequestInterface::class);
        $this->httpRequestBuilder->expects(self::once())
            ->method('build')
            ->willReturn($requestInterface);

        $httpResponse = self::createMock(ResponseInterface::class);
        $httpResponse->method('getStatusCode')
            ->willReturn(200);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::once())
            ->method('sendAsync')
            ->with($requestInterface)
            ->willReturn(new FulfilledPromise($httpResponse));

        $this->responseBuilder->expects(self::once())
            ->method('build')
            ->willReturn(self::createAuthTokenResponse($token));

        $this->clientFactory->method('create')
            ->willReturn($client);

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getSessionToken();

        self::assertEquals($token, $result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function getSessionTokenWhenAuthServiceThrowExceptionWillReturnNul(): void
    {
        $cacheItem = self::createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')
            ->willReturn(false);

        $cacheItem->expects(self::never())
            ->method('get');

        $cacheItem->expects(self::never())
            ->method('set');

        $cacheItem->expects(self::never())
            ->method('expiresAfter');

        $this->cache->method('getItem')
            ->willReturn($cacheItem);

        $requestInterface = self::createMock(RequestInterface::class);
        $this->httpRequestBuilder->expects(self::once())
            ->method('build')
            ->willReturn($requestInterface);

        $client = $this->createMock(HttpClientInterface::class);
        $client->expects(self::once())
            ->method('sendAsync')
            ->with($requestInterface)
            ->willThrowException(new \Exception('some_error'));

        $this->clientFactory->method('create')
            ->willReturn($client);

        $this->exceptionLogger->expects(self::once())
            ->method('error')
            ->with(self::isInstanceOf(ProviderException::class));

        $service = $this->createService();
        $service->setCache($this->cache);

        $result = $service->getSessionToken();

        self::assertNull($result);
    }

    private function createService(): AuthService
    {
        $service = new AuthService(
            $this->config,
            $this->exceptionLogger,
            $this->httpRequestBuilder,
            $this->responseBuilder,
            $this->logger,
            $this->clientFactory,
        );

        $service->setCache($this->cache);

        return $service;
    }

    private function createAuthTokenInfoResponse(\DateTimeImmutable $expiresIn): AuthTokenInfoResponse
    {
        $response = new AuthTokenInfoResponse();

        $scope = new AuthScope();

        ReflectionPropertyHelper::rflSetProperty($scope, 'id', Scope::SCOPE_CHARGE_INFO);
        ReflectionPropertyHelper::rflSetProperty($response, 'accessToken', 'some_token');
        ReflectionPropertyHelper::rflSetProperty($response, 'clientId', 'some_clientId');
        ReflectionPropertyHelper::rflSetProperty($response, 'scopes', [$scope]);
        ReflectionPropertyHelper::rflSetProperty($response, 'expiresIn', $expiresIn->getTimestamp());

        return $response;
    }

    private function createAuthTokenResponse(string $token): AuthTokenCreateResponse
    {
        $response = new AuthTokenCreateResponse();

        ReflectionPropertyHelper::rflSetProperty($response, 'accessToken', $token);
        ReflectionPropertyHelper::rflSetProperty($response, 'expiresIn', (new \DateTimeImmutable())->getTimestamp());

        return $response;
    }
}
