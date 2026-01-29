<?php

declare(strict_types=1);

namespace App\Service\Provider\Builder;

use App\Service\Provider\Exception\ProviderBadResponseException;
use App\Service\Provider\Exception\ProviderSerializationException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// TODO: add unit test
class ResponseBuilder
{
    public const FORMAT_JSON = ProviderSerializer::FORMAT_JSON;
    public const FORMAT_XML = ProviderSerializer::FORMAT_XML;

    public function __construct(
        private readonly ProviderSerializer $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    /**
     * @param array<string, mixed>|string $data
     *
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     */
    public function build(
        array|string $data,
        string $responseClass,
        string $format = ProviderSerializer::FORMAT_JSON,
    ): object {
        $response = $this->serializer->deserialize($data, $responseClass, $format);

        $errors = $this->validator->validate($response);
        if ($errors->count() > 0) {
            throw new ProviderBadResponseException($errors, 'Bad response');
        }

        return $response;
    }
}
