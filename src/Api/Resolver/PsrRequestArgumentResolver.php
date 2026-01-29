<?php

declare(strict_types=1);

namespace App\Api\Resolver;

use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapUploadedFile;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class PsrRequestArgumentResolver implements ValueResolverInterface
{
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        /** @var MapUploadedFile|null $attribute */
        $attribute = $argument->getAttributesOfType(
            MapUploadedFile::class,
            ArgumentMetadata::IS_INSTANCEOF
        )[0] ?? null;

        if (!$attribute) {
            return [];
        }

        $psr17Factory = new Psr17Factory();
        $psrHttpFactory = new PsrHttpFactory($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory);

        return [$psrHttpFactory->createRequest($request)];
    }
}
