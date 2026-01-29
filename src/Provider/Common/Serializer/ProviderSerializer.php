<?php

declare(strict_types=1);

namespace App\Provider\Common\Serializer;

use App\Provider\Common\Exception\ProviderBadRequestException;
use App\Provider\Common\Request\ProviderRequest;
use JMS\Serializer\Naming\IdenticalPropertyNamingStrategy;
use JMS\Serializer\Serializer;
use JMS\Serializer\SerializerBuilder;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * TODO: remove this class.
 *
 * @deprecated
 */
class ProviderSerializer
{
    public readonly Serializer $serializer;

    public function __construct(
        private readonly ValidatorInterface $validator,
    ) {
        $serializeBuilder = SerializerBuilder::create();
        $serializeBuilder->setPropertyNamingStrategy(new IdenticalPropertyNamingStrategy());

        $this->serializer = $serializeBuilder->build();
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ProviderBadRequestException
     *
     * @deprecated
     */
    public function validateAndSerialize(ProviderRequest $request): array
    {
        $errors = $this->validator->validate($request);

        if ($errors->count() > 0) {
            throw new ProviderBadRequestException($errors, 'Bad request');
        }

        return $this->serializer->toArray($request);
    }
}
