<?php

declare(strict_types=1);

namespace App\Api\Resolver;

use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class PaymentVerificationContentArgumentResolver implements ValueResolverInterface
{
    public function __construct(
        private PaymentVerificationContentStorage $contentStorage,
    ) {
    }

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        /** @var MapQueryParameter|null $attribute */
        $attribute = $argument->getAttributesOfType(
            MapQueryParameter::class,
            ArgumentMetadata::IS_INSTANCEOF
        )[0] ?? null;

        if (!$attribute) {
            return [];
        }

        $options = $attribute->options;

        $contentId = $request->attributes->get($options['parameter'] ?? 'id');

        $dto = $this->contentStorage->getContent($contentId);

        if (!$dto) {
            throw new NotFoundHttpException('Content not found');
        }

        return [$dto];
    }
}
