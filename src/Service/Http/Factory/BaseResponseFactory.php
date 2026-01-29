<?php

declare(strict_types=1);

namespace App\Service\Http\Factory;

use App\Service\Http\Exception\BadResponseHttpException;
use App\Service\Http\Request\HttpRequest;
use App\Service\Http\Response\HttpResponse;
use JMS\Serializer\SerializerInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * @deprecated
 */
class BaseResponseFactory
{
    public function __construct(
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    /**
     * @throws BadResponseHttpException
     */
    public function createResponse(HttpRequest $request, ResponseInterface $response): HttpResponse
    {
        if ($response->getStatusCode() >= 200 && $response->getStatusCode() <= 299) {
            return $this->buildSuccessResponse($request, $response);
        }

        return $this->buildErrorResponse($request, $response);
    }

    /**
     * @throws BadResponseHttpException
     */
    private function buildSuccessResponse(HttpRequest $request, ResponseInterface $response): HttpResponse
    {
        $responseClassName = $this->getResponseClassName($request);

        $body = $response->getBody()->getContents();
        /** @var HttpResponse $providerResponse */
        $providerResponse = $this->serializer->deserialize(
            $body,
            $responseClassName,
            $this->getFormat($response)
        );
        $providerResponse->setRaw($body);

        /** @var ConstraintViolationList $constraintViolations */
        $constraintViolations = $this->validator->validate($providerResponse);

        if ($constraintViolations->count() > 0) {
            throw new BadResponseHttpException((string) $constraintViolations);
        }

        return $providerResponse;
    }

    /**
     * @throws BadResponseHttpException
     */
    private function buildErrorResponse(HttpRequest $request, ResponseInterface $response): HttpResponse
    {
        $responseClassName = $this->getErrorClassName($request);
        if (!$responseClassName) {
            throw new BadResponseHttpException('Bad response: ' . $response->getStatusCode());
        }

        return $this->serializer->deserialize(
            $response->getBody()->getContents(),
            $responseClassName,
            $this->getFormat($response)
        );
    }

    private function getResponseClassName(HttpRequest $request): string
    {
        return \str_replace('Request', 'Response', $request::class);
    }

    private function getErrorClassName(HttpRequest $request): ?string
    {
        $responseClassName = $this->getResponseClassName($request);
        if (\method_exists($responseClassName, 'getErrorResponseClassName')) {
            return $responseClassName::getErrorResponseClassName();
        }

        return null;
    }

    private function getFormat(ResponseInterface $response): string
    {
        $contentType = $response->getHeader('Content-type')[0] ?? '';

        return match (true) {
            \str_contains($contentType, 'application/xml'),
            \str_contains($contentType, 'application/xhtml+xml') => 'xml',
            default => 'json'
        };
    }
}
