<?php

declare(strict_types=1);

namespace App\Tests\Integration\Service\AuthService\Request;

use App\Service\AuthService\Request\AuthTokenCreateRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class AuthTokenCreateRequestAssertTest extends KernelTestCase
{
    private ?ValidatorInterface $validator = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        self::bootKernel();

        $container = self::getContainer();

        $this->validator = $container->get(ValidatorInterface::class);
    }

    protected function tearDown(): void
    {
        $this->validator = null;

        parent::tearDown();
    }

    /**
     * @param array<string> $expectedFields
     */
    #[Test]
    #[DataProvider('notValidAuthTokenInfoRequestDataProvider')]
    public function validateWhenAuthTokenInfoRequestNotValidWillThrowValidationException(
        AuthTokenCreateRequest $request,
        string $expectedErrorCode,
        array $expectedFields
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($request);

        /** @var array<ConstraintViolation> $errorList */
        $errorList = \iterator_to_array($errors->findByCodes($expectedErrorCode));

        $errorFields = \array_map(static function (ConstraintViolation $error): string {
            return $error->getPropertyPath();
        }, $errorList);

        foreach ($expectedFields as $field) {
            self::assertContains($field, $errorFields);
        }

        self::assertSameSize($expectedFields, $errorFields);
    }

    #[Test]
    #[DataProvider('validAuthTokenInfoRequestDataProvider')]
    public function validateWhenAuthTokenInfoRequestWillCountException0(
        AuthTokenCreateRequest $request
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($request);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{AuthTokenCreateRequest, string, array<string>}>
     */
    public static function notValidAuthTokenInfoRequestDataProvider(): iterable
    {
        yield 'with empty fields' => [
            new AuthTokenCreateRequest('', '', ''),
            NotBlank::IS_BLANK_ERROR,
            ['grantType', 'clientId', 'clientSecret'],
        ];
    }

    /**
     * @return iterable<string, array{AuthTokenCreateRequest}>
     */
    public static function validAuthTokenInfoRequestDataProvider(): iterable
    {
        yield 'with not empty fields' => [
            new AuthTokenCreateRequest('some_value', 'some_value', 'some_value'),
        ];
    }
}
