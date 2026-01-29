<?php

declare(strict_types=1);

namespace App\Service\Provider\Builder;

use App\Service\Provider\Exception\ProviderBadRequestException;
use App\Service\Provider\Exception\ProviderSerializationException;
use App\Service\Provider\Request\ProviderRequestBodyInterface;
use App\Service\Provider\Request\ProviderRequestHeadersInterface;
use App\Service\Provider\Request\ProviderRequestInterface;
use App\Service\Provider\Request\ProviderRequestQueryInterface;
use App\Service\Provider\UserAgentProvider;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// TODO: add unit test
class HttpRequestBuilder
{
    public const string FORMAT_JSON = ProviderSerializer::FORMAT_JSON;
    public const string FORMAT_XML = ProviderSerializer::FORMAT_XML;
    public const string FORMAT_FORM_URLENCODED = 'form_urlencoded';

    public function __construct(
        private readonly ProviderSerializer $serializer,
        private readonly ValidatorInterface $validator,
        private readonly UserAgentProvider $userAgentProvider,
    ) {
    }

    /**
     * @param array<string, mixed> $headers
     *
     * @throws ProviderBadRequestException
     * @throws ProviderSerializationException
     */
    public function build(
        ProviderRequestInterface $request,
        string $baseUri,
        array $headers = [],
        string $format = self::FORMAT_JSON,
        string $suffix = '',
    ): RequestInterface {
        $this->validate($request);

        return new Request(
            \strtoupper($request->getMethod()),
            $this->buildUri($request, $baseUri, $suffix),
            $this->buildHeaders($request, $headers, $format),
            $this->buildBody($request, $format),
        );
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ProviderBadRequestException
     * @throws ProviderSerializationException
     */
    public function toArray(object $request): array
    {
        $this->validate($request);

        return $this->serializer->toArray($request);
    }

    /**
     * @throws ProviderBadRequestException
     */
    private function validate(object $request): void
    {
        $errors = $this->validator->validate($request);
        if ($errors->count() > 0) {
            throw new ProviderBadRequestException($errors, 'Bad request');
        }
    }

    /**
     * @return array<string, mixed>|string
     *
     * @throws ProviderSerializationException
     */
    private function getRequestQuery(ProviderRequestInterface $request): string|array
    {
        if ($request->getTarget() !== ProviderRequestInterface::TARGET_QUERY) {
            return [];
        }

        return $request instanceof ProviderRequestQueryInterface
            ? $request->getQuery()
            : $this->serializer->toArray($request);
    }

    /**
     * @throws ProviderSerializationException
     */
    private function buildUri(
        ProviderRequestInterface $request,
        string $baseUri,
        string $suffix = '',
    ): string {
        $uri = \sprintf(
            '%s/%s%s',
            \rtrim($baseUri, '/'),
            \ltrim($request->getUri(), '/'),
            $suffix
        );

        $query = $this->getRequestQuery($request);
        if ($query) {
            $uri = \sprintf(
                '%s?%s',
                $uri,
                \is_array($query) ? \http_build_query($query) : $query
            );
        }

        return $uri;
    }

    /**
     * @param array<string, mixed> $headers
     *
     * @return array<string, mixed>
     */
    private function buildHeaders(
        ProviderRequestInterface $request,
        array $headers,
        string $format,
    ): array {
        if ($request instanceof ProviderRequestHeadersInterface) {
            $headers = \array_merge($headers, $request->getHeaders());
        }

        if (!isset($headers['Content-Type'])) {
            $headers['Content-Type'] = match ($format) {
                self::FORMAT_XML => 'application/xml',
                self::FORMAT_FORM_URLENCODED => 'application/x-www-form-urlencoded',
                default => 'application/json',
            };
        }

        if (!isset($headers['User-Agent'])) {
            $headers['User-Agent'] = $this->userAgentProvider->getUserAgent();
        }

        return $headers;
    }

    /**
     * @throws ProviderSerializationException
     */
    private function buildBody(ProviderRequestInterface $request, string $format): ?string
    {
        if ($request->getTarget() !== ProviderRequestInterface::TARGET_BODY) {
            return null;
        }

        if ($request instanceof ProviderRequestBodyInterface) {
            $body = $request->getBody();
        } elseif ($format === self::FORMAT_FORM_URLENCODED) {
            $body = $this->serializer->toArray($request);
        } else {
            $body = $this->serializer->serialize($request, $format);
        }

        if (\is_array($body)) {
            if ($format === self::FORMAT_FORM_URLENCODED) {
                $body = \http_build_query($body);
            } else {
                $body = $this->serializer->serialize($body, $format);
            }
        }

        return $body;
    }
}
