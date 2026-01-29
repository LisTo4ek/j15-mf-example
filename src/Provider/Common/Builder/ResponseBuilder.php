<?php

declare(strict_types=1);

namespace App\Provider\Common\Builder;

use App\Provider\Common\Exception\ProviderBadResponseException;
use App\Provider\Common\Exception\ProviderSerializationException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// TODO: add unit test
final readonly class ResponseBuilder
{
    public const string FORMAT_JSON = ProviderSerializer::FORMAT_JSON;
    public const string FORMAT_XML = ProviderSerializer::FORMAT_XML;

    public function __construct(
        private ProviderSerializer $serializer,
        private ValidatorInterface $validator,
    ) {
    }

    /**
     * @param array<string, mixed>|string $data
     *
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     */
    public function build(
        array|string|null $data,
        string $responseClass,
        string $format = ProviderSerializer::FORMAT_JSON,
    ): object {
        $response = $this->serializer->deserialize($data ?? [], $responseClass, $format);

        $errors = $this->validator->validate($response);
        if ($errors->count() > 0) {
            throw new ProviderBadResponseException($errors, 'Bad response');
        }

        return $response;
    }
}
