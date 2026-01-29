<?php

declare(strict_types=1);

namespace App\Tests\Integration\Service\AuthService\Response;

use App\Service\AuthService\Response\AuthTokenInfoResponse;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class AuthTokenInfoResponseAssertTest extends KernelTestCase
{
    private ?ValidatorInterface $validator = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        self::bootKernel();

        $this->validator = self::getContainer()->get(ValidatorInterface::class);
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
    #[DataProvider('notValidAuthTokenInfoResponseDataProvider')]
    public function validateWhenAuthTokenInfoResponseNotValidWillThrowValidationException(
        AuthTokenInfoResponse $response,
        string $expectedErrorCode,
        array $expectedFields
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
    #[DataProvider('validAuthTokenInfoResponseDataProvider')]
    public function validateWhenAuthTokenInfoResponseWillCountException0(
        AuthTokenInfoResponse $response
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($response);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{AuthTokenInfoResponse, string, array<string>}>
     */
    public static function notValidAuthTokenInfoResponseDataProvider(): iterable
    {
        $response = new AuthTokenInfoResponse();

        ReflectionPropertyHelper::rflSetProperty($response, 'accessToken', '');
        ReflectionPropertyHelper::rflSetProperty($response, 'clientId', '');

        yield 'with empty fields' => [
            $response,
            NotBlank::IS_BLANK_ERROR,
            ['accessToken', 'clientId', 'expiresIn'],
        ];
    }

    /**
     * @return iterable<string, array{AuthTokenInfoResponse}>
     */
    public static function validAuthTokenInfoResponseDataProvider(): iterable
    {
        $response = new AuthTokenInfoResponse();

        ReflectionPropertyHelper::rflSetProperty($response, 'accessToken', 'some_value');
        ReflectionPropertyHelper::rflSetProperty($response, 'clientId', 'some_value');
        ReflectionPropertyHelper::rflSetProperty($response, 'expiresIn', 100);

        yield 'with not empty fields' => [
            $response,
        ];
    }
}
