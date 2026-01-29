<?php

declare(strict_types=1);

namespace App\Tests\Integration\Service\AuthService\Response;

use App\Service\AuthService\Response\AuthTokenCreateResponse;
use App\Tests\Helpers\ReflectionPropertyHelper;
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
    #[DataProvider('notValidAuthTokenResponseDataProvider')]
    public function validateWhenAuthTokenResponseNotValidWillThrowValidationException(
        AuthTokenCreateResponse $response,
        string $expectedErrorCode,
        array $expectedFields,
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($response);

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
    #[DataProvider('validAuthTokenResponseDataProvider')]
    public function validateWhenAuthTokenResponseWillCountException0(
        AuthTokenCreateResponse $response,
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($response);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{AuthTokenCreateResponse, string, array<string>}>
     */
    public static function notValidAuthTokenResponseDataProvider(): iterable
    {
        $response = new AuthTokenCreateResponse();

        ReflectionPropertyHelper::rflSetProperty($response, 'accessToken', '');
        ReflectionPropertyHelper::rflSetProperty($response, 'tokenType', '');
        ReflectionPropertyHelper::rflSetProperty($response, 'expiresIn', null);

        yield 'with empty fields' => [
            $response,
            NotBlank::IS_BLANK_ERROR,
            ['accessToken', 'tokenType', 'expiresIn'],
        ];
    }

    /**
     * @return iterable<string, array{AuthTokenCreateResponse}>
     */
    public static function validAuthTokenResponseDataProvider(): iterable
    {
        $response = new AuthTokenCreateResponse();

        ReflectionPropertyHelper::rflSetProperty($response, 'accessToken', 'some_value');
        ReflectionPropertyHelper::rflSetProperty($response, 'tokenType', 'some_value');
        ReflectionPropertyHelper::rflSetProperty($response, 'expiresIn', 1234);

        yield 'with not empty fields' => [
            $response,
        ];
    }
}
