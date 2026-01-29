<?php

declare(strict_types=1);

namespace App\Api\Resolver;

use App\Api\Exception\ApiRequestValidationException;
use App\Api\Serializer\Serializer;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Event\ControllerArgumentsEvent;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Serializer\Exception\PartialDenormalizationException;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final readonly class ArgumentResolver implements ValueResolverInterface, EventSubscriberInterface
{
    /**
     * @see \Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer::DISABLE_TYPE_ENFORCEMENT
     * @see DenormalizerInterface::COLLECT_DENORMALIZATION_ERRORS
     */
    private const array CONTEXT_DENORMALIZE = [
        'disable_type_enforcement' => true,
        'collect_denormalization_errors' => true,
    ];

    public function __construct(
        private Serializer $serializer,
        private ?ValidatorInterface $validator = null,
        private ?TranslatorInterface $translator = null,
    ) {
    }

    /**
     * @return iterable<MapQueryString|MapRequestPayload>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $attribute = $argument->getAttributesOfType(MapQueryString::class, ArgumentMetadata::IS_INSTANCEOF)[0]
            ?? $argument->getAttributesOfType(MapRequestPayload::class, ArgumentMetadata::IS_INSTANCEOF)[0]
            ?? null;

        if (!$attribute) {
            return [];
        }

        $attribute->metadata = $argument;

        return [$attribute];
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER_ARGUMENTS => 'onKernelControllerArguments',
        ];
    }

    /**
     * @throws ApiRequestValidationException
     */
    public function onKernelControllerArguments(ControllerArgumentsEvent $event): void
    {
        $arguments = $event->getArguments();

        foreach ($arguments as $i => $argument) {
            [$payloadMapper, $validationFailedCode] = $this->extractPayloadMapper($argument);

            if (!$payloadMapper) {
                continue;
            }

            $request = $event->getRequest();

            $arguments[$i] = $this->extractPayload($request, $argument, $payloadMapper, $validationFailedCode);
        }

        $event->setArguments($arguments);
    }

    /**
     * @return array{0: callable|null, 1: int|null}
     */
    private function extractPayloadMapper(mixed $argument): array
    {
        if ($argument instanceof MapQueryString) {
            return [$this->mapQueryString(...), $argument->validationFailedStatusCode ?? Response::HTTP_BAD_REQUEST];
        }

        if ($argument instanceof MapRequestPayload) {
            return [
                $this->mapRequestPayload(...),
                $argument->validationFailedStatusCode ?? Response::HTTP_PRECONDITION_FAILED,
            ];
        }

        return [null, null];
    }

    private static function getType(MapQueryString|MapRequestPayload $argument): string
    {
        $type = $argument->metadata->getType();
        if (!$type) {
            throw new \LogicException(
                sprintf(
                    'Could not resolve the "$%s" controller argument: argument should be typed.',
                    $argument->metadata->getName()
                )
            );
        }

        return $type;
    }

    /**
     * @throws ApiRequestValidationException
     */
    private function extractPayload(
        Request $request,
        MapQueryString|MapRequestPayload $argument,
        callable $mapper,
        int $validationFailedCode,
    ): mixed {
        $type = self::getType($argument);

        $extractor = $this->validator
            ? $this->extractWithValidation(...)
            : $this->extractWithoutValidation(...);

        $payload = $extractor(
            $request,
            $argument,
            $type,
            $mapper,
            $validationFailedCode
        );

        if ($payload === null && !$argument->metadata->isNullable()) {
            throw new HttpException($validationFailedCode);
        }

        return $payload;
    }

    private function mapQueryString(Request $request, string $type, MapQueryString $attribute): ?object
    {
        $data = [];
        self::getQueryParams($request, $data);
        self::addAdditionalParams($request, $data);

        return $this->serializer->denormalize(
            $data,
            $type,
            null,
            self::CONTEXT_DENORMALIZE + $attribute->serializationContext
        );
    }

    private function mapRequestPayload(Request $request, string $type, MapRequestPayload $attribute): ?object
    {
        $data = [];
        self::getQueryParams($request, $data);
        self::getBodyParams($request, $attribute, $data);
        self::addAdditionalParams($request, $data);

        return $this->serializer->denormalize(
            $data,
            $type,
            null,
            self::CONTEXT_DENORMALIZE + $attribute->serializationContext
        );
    }

    /**
     * @throws ApiRequestValidationException
     */
    private function extractWithValidation(
        Request $request,
        MapQueryString|MapRequestPayload $argument,
        string $type,
        callable $mapper,
        int $validationFailedCode,
    ): mixed {
        $violations = new ConstraintViolationList();
        try {
            $payload = $mapper($request, $type, $argument);
        } catch (PartialDenormalizationException $e) {
            $trans = $this->translator ? $this->translator->trans(...) : static fn($m, $p) => strtr($m, $p);
            foreach ($e->getErrors() as $error) {
                $parameters = ['{{ type }}' => implode('|', $error->getExpectedTypes())];
                if ($error->canUseMessageForUser()) {
                    $parameters['hint'] = $error->getMessage();
                }
                $template = 'This value should be of type {{ type }}.';
                $message = $trans($template, $parameters, 'validators');
                $violations->add(
                    new ConstraintViolation($message, $template, $parameters, null, $error->getPath(), null)
                );
            }
            $payload = $e->getData();
        }

        if ($payload !== null) {
            $violations->addAll(
                $this->validator->validate($payload, null, $argument->validationGroups ?? null)
            );
        }

        if (\count($violations)) {
            throw new ApiRequestValidationException($violations, $validationFailedCode);
        }

        return $payload;
    }

    private function extractWithoutValidation(
        Request $request,
        MapQueryString|MapRequestPayload $argument,
        string $type,
        callable $mapper,
        int $validationFailedCode,
    ): mixed {
        try {
            $payload = $mapper($request, $type, $argument);
        } catch (PartialDenormalizationException $e) {
            throw new HttpException(
                $validationFailedCode,
                implode("\n", array_map(static fn($e) => $e->getMessage(), $e->getErrors())),
                $e
            );
        }

        return $payload;
    }

    private static function validateFormat(?string $format, MapRequestPayload $attribute): void
    {
        if ($format === null) {
            throw new HttpException(Response::HTTP_UNSUPPORTED_MEDIA_TYPE, 'Unsupported format.');
        }

        if ($format === 'form') {
            throw new HttpException(Response::HTTP_BAD_REQUEST, 'Request payload contains invalid "form" data.');
        }

        if ($attribute->acceptFormat && !\in_array($format, (array) $attribute->acceptFormat, true)) {
            throw new HttpException(
                Response::HTTP_UNSUPPORTED_MEDIA_TYPE,
                \sprintf(
                    'Unsupported format, expects "%s", but "%s" given.',
                    \implode('", "', (array) $attribute->acceptFormat),
                    $format
                )
            );
        }
    }

    private static function getQueryParams(Request $request, array &$data): void
    {
        $data = \array_merge($data, $request->request->all(), $request->query->all());
    }

    private static function getBodyParams(Request $request, MapRequestPayload $attribute, array &$data): void
    {
        $format = $request->getContentTypeFormat();
        self::validateFormat($format, $attribute);

        if ($format === 'json') {
            $isJsonValid = \json_validate($request->getContent());

            if (!$isJsonValid) {
                throw new HttpException(
                    Response::HTTP_BAD_REQUEST,
                    'Request payload contains invalid "json" data.'
                );
            }

            $data = \array_merge($data, \json_decode($request->getContent(), true));
        }
    }

    private static function addAdditionalParams(Request $request, array &$data): void
    {
        $data = \array_merge(
            [
                'idempotency_key' => $request->headers->get('idempotency-key'),
                'user_agent' => $request->headers->get('User-Agent'),
            ],
            $data
        );
    }
}
