<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Charge\Message\AuthorizeMessage;
use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Domain\Charge\Service\Authorize\AuthorizeServiceInterface;
use App\Domain\Charge\Service\Authorize\PaymentOptionManualProviderService;
use App\Domain\Validation\ContainsValidProvider;
use App\Domain\Validation\ContainsValidProviderValidator;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception as MockObjectException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Rule\InvocationOrder;
use PHPUnit\Framework\MockObject\Rule\InvokedCount as InvokedCountMatcher;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidProviderValidatorTest extends AbstractValidatorTestCase
{
    /**
     * @throws MockObjectException
     */
    #[Test]
    #[DataProvider('validatorDataProvider')]
    /**
     * @param array<int, array{expectedCount: InvocationOrder, expectedMessage: string}> $violations
     */
    public function testValidator(
        Provider|string $provider,
        bool $isAuthorizeServiceFound,
        bool $isManualProviderSupported,
        array $violations,
    ): void {
        $charge = $this->createCharge();
        $message = AuthorizeMessage::create($charge, 'test_return_url');
        /** @var MockObject|ContainsValidProvider $constraint */
        $constraint = $this->createConstraint(ContainsValidProvider::class);
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);
        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $authorizeService = $this->createAuthorizeService($isAuthorizeServiceFound);
        $manualService = $this->createManualService($isManualProviderSupported);

        if (!empty($violations)) {
            foreach ($violations as $violation) {
                $executionContextMock->expects($violation['expectedCount'])
                    ->method('buildViolation')
                    ->with($violation['expectedMessage'])
                    ->willReturn($constraintViolationBuilder);
            }
        } else {
            $executionContextMock->expects(self::never())
                ->method('buildViolation');
        }

        $executionContextMock
            ->method('getObject')
            ->willReturn($message);

        $this
            ->createValidator($executionContextMock, $authorizeService, $manualService)
            ->validate($provider, $constraint);
    }

    protected function createValidator(
        ExecutionContextInterface|MockObject $executionContextMock,
        AuthorizeService|MockObject $authorizeService,
        PaymentOptionManualProviderService|MockObject $manualService,
    ): ConstraintValidator {
        $validator = new ContainsValidProviderValidator(
            $authorizeService,
            $manualService
        );

        $validator->initialize($executionContextMock);

        return $validator;
    }

    /**
     * @return iterable<string, array{
     *     provider: Provider|string,
     *     isAuthorizeServiceFound: bool,
     *     isManualProviderSupported: bool,
     *     violations: array<int, array{expectedCount: InvocationOrder, expectedMessage: string}>,
     * }>
     */
    public static function validatorDataProvider(): iterable
    {
        yield 'invalid provider value' => [
            'provider' => 'test_invalid_provider_value',
            'isAuthorizeServiceFound' => false,
            'isManualProviderSupported' => false,
            'violations' => [
                [
                    'expectedCount' => new InvokedCountMatcher(1),
                    'expectedMessage' => ContainsValidProvider::INVALID_PROVIDER_VALUE_ERROR_MESSAGE,
                ]
            ]
        ];

        yield 'with manual provider and not supported payment option' => [
            'provider' => Provider::MANUAL,
            'isAuthorizeServiceFound' => false,
            'isManualProviderSupported' => false,
            'violations' => [
                [
                    'expectedCount' => new InvokedCountMatcher(1),
                    'expectedMessage' => ContainsValidProvider::INVALID_PROVIDER_ERROR_MESSAGE,
                ]
            ]
        ];

        yield 'with manual provider and supported payment option' => [
            'provider' => Provider::MANUAL,
            'isAuthorizeServiceFound' => false,
            'isManualProviderSupported' => true,
            'violations' => []
        ];

        yield 'with invalid Provider' => [
            'provider' => Provider::AMEX,
            'isAuthorizeServiceFound' => false,
            'isManualProviderSupported' => false,
            'violations' => [
                [
                    'expectedCount' => new InvokedCountMatcher(1),
                    'expectedMessage' => ContainsValidProvider::INVALID_PROVIDER_ERROR_MESSAGE,
                ]
            ]
        ];

        yield 'with valid Provider provider' => [
            'provider' => Provider::AMEX,
            'isAuthorizeServiceFound' => true,
            'isManualProviderSupported' => false,
            'violations' => []
        ];
    }

    /**
     * @throws MockObjectException
     */
    private function createCharge(): MockObject|CheckoutCharge
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        return $charge;
    }

    private function createAuthorizeService(bool $isAuthorizeServiceFound): AuthorizeService|MockObject
    {
        $service = self::createMock(AuthorizeService::class);
        $service
            ->method('findService')
            ->willReturn(
                $isAuthorizeServiceFound
                    ? self::createMock(AuthorizeServiceInterface::class)
                    : null
            );

        return $service;
    }

    private function createManualService(
        bool $isManualProviderSupported
    ): PaymentOptionManualProviderService|MockObject {
        $service = self::createMock(
            PaymentOptionManualProviderService::class
        );

        $service
            ->method('isSupported')
            ->willReturn($isManualProviderSupported);

        return $service;
    }
}
