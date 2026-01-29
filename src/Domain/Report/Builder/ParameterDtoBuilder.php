<?php

declare(strict_types=1);

namespace App\Domain\Report\Builder;

use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportLogicException;
use App\Domain\Report\Exception\ReportSerializationException;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ParameterDtoBuilder
{
    public function __construct(
        private readonly NormalizerInterface $normalizer,
        private readonly DenormalizerInterface $denormalizer,
    ) {
    }

    /**
     * @throws ReportSerializationException
     */
    public function toArray(ParametersDtoInterface $parametersDto): array
    {
        try {
            return $this->normalizer->normalize($parametersDto);
        } catch (ExceptionInterface $e) {
            throw new ReportSerializationException('Error while normalizing data', previous: $e);
        }
    }

    /**
     * @throws ReportLogicException|ReportSerializationException
     */
    public function build(array $data, string $classDto): ParametersDtoInterface
    {
        try {
            $object = $this->denormalizer->denormalize($data, $classDto);
        } catch (ExceptionInterface $e) {
            throw new ReportSerializationException('Error while denormalizing data', previous: $e);
        }

        if ($object instanceof ParametersDtoInterface === false) {
            throw new ReportLogicException('Class must implement ' . ParametersDtoInterface::class);
        }

        return $object;
    }
}
