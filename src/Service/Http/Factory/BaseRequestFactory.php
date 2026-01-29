<?php

declare(strict_types=1);

namespace App\Service\Http\Factory;

use App\Service\Http\Exception\BadRequestHttpException;
use App\Service\Http\Request\HttpRequest;
use JMS\Serializer\ArrayTransformerInterface;
use JMS\Serializer\SerializerInterface;
use Nyholm\Psr7\Request;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * @deprecated
 */
class BaseRequestFactory
{
    public function __construct(
        private readonly ValidatorInterface $validator,
        private readonly SerializerInterface $serializer,
        private readonly ArrayTransformerInterface $arrayTransformer,
    ) {
    }

    /**
     * @throws BadRequestHttpException
     */
    public function createRequest(HttpRequest $request): RequestInterface
    {
        /** @var ConstraintViolationList $constraintViolations */
        $constraintViolations = $this->validate($request);

        if ($constraintViolations->count() > 0) {
            throw new BadRequestHttpException((string) $constraintViolations);
        }

        return new Request(
            $request->method,
            $this->buildUri($request),
            $request->getHeaders(),
            $this->buildBody($request)
        );
    }

    private function validate(HttpRequest $request): ConstraintViolationListInterface
    {
        return $this->validator->validate($request);
    }

    private function buildUri(HttpRequest $request): string
    {
        return $request->method === 'GET'
            ? \sprintf(
                '%s?%s',
                $request->url,
                \http_build_query($this->arrayTransformer->toArray($request))
            )
            : $request->url;
    }

    private function buildBody(HttpRequest $request): ?string
    {
        return $request->method === 'POST'
            ? $this->serializer->serialize($request, 'json')
            : null;
    }
}
