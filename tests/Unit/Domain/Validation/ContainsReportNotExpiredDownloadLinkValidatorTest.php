<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsReportNotExpiredDownloadLink;
use App\Domain\Validation\ContainsReportNotExpiredDownloadLinkValidator;
use App\Entity\Report;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsReportNotExpiredDownloadLinkValidatorTest extends TestCase
{
    private const string EXPIRATION_INTERVAL = 'P1D';

    /**
     * @throws \DateMalformedIntervalStringException
     * @throws Exception
     */
    public function testValidateWhenConstraintIsNotContainsReportNotExpiredDownloadLinkWillThrowError(): void
    {
        $value = new \stdClass();
        $constraint = self::createMock(Constraint::class);

        $this->expectException(UnexpectedTypeException::class);

        $validator = $this->createValidator();

        $validator->validate($value, $constraint);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    #[DataProvider('notAddViolationDataProvider')]
    public function testValidateWillNotAddViolation(
        callable $providedValue,
    ): void {
        [$value, $constraint, $executionContext] = $providedValue($this);

        $executionContext->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidator();
        $validator->initialize($executionContext);

        $validator->validate($value, $constraint);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    #[DataProvider('addViolationDataProvider')]
    public function testValidateWillAddViolation(
        callable $providedValue,
    ): void {
        [$value, $constraint, $executionContext] = $providedValue($this);

        $violation = $this->createMock(ConstraintViolationBuilderInterface::class);
        $violation->expects(self::once())
            ->method('setCode')
            ->with(ContainsReportNotExpiredDownloadLink::REPORT_EXPIRED_DOWNLOAD_LINK_ERROR)
            ->willReturnSelf();
        $violation->expects(self::once())
            ->method('addViolation')
            ->willReturnSelf();

        $executionContext->expects(self::once())
            ->method('buildViolation')
            ->willReturn($violation);

        $validator = $this->createValidator();
        $validator->initialize($executionContext);

        $validator->validate($value, $constraint);
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function notAddViolationDataProvider(): iterable
    {
        yield 'value not instance of report' => [
            static function (self $testCase): array {
                $value = new \stdClass();

                $constraint = $testCase->createMock(ContainsReportNotExpiredDownloadLink::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                return [$value, $constraint, $executionContext];
            },
        ];

        yield 'report linkSendAt value is null' => [
            static function (self $testCase): array {
                $value = $testCase->createMock(Report::class);
                $value->method('getLinkSentAt')
                    ->willReturn(null);

                $constraint = $testCase->createMock(ContainsReportNotExpiredDownloadLink::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                return [$value, $constraint, $executionContext];
            },
        ];

        yield 'report link not has been expired' => [
            static function (self $testCase): array {
                $value = $testCase->createMock(Report::class);
                $value->method('getLinkSentAt')
                    ->willReturnCallback(
                        static fn() => (new \DateTimeImmutable())
                            ->sub(new \DateInterval(self::EXPIRATION_INTERVAL))
                            ->modify('+3 second')
                    );
                $value->method('getDownloadLink')
                    ->willReturn('test');

                $constraint = $testCase->createMock(ContainsReportNotExpiredDownloadLink::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                return [$value, $constraint, $executionContext];
            },
        ];
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function addViolationDataProvider(): iterable
    {
        yield 'report link has been expired' => [
            static function (self $testCase): array {
                $value = $testCase->createMock(Report::class);
                $value->method('getLinkSentAt')
                    ->willReturnCallback(
                        static fn() => (new \DateTimeImmutable())
                            ->sub(new \DateInterval(self::EXPIRATION_INTERVAL))
                            ->modify('-1 second')
                    );
                $value->method('getDownloadLink')
                    ->willReturn('test');

                $constraint = $testCase->createMock(ContainsReportNotExpiredDownloadLink::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                return [$value, $constraint, $executionContext];
            },
        ];

        yield 'report link not set' => [
            static function (self $testCase): array {
                $value = $testCase->createMock(Report::class);
                $value->method('getLinkSentAt')
                    ->willReturnCallback(
                        static fn() => (new \DateTimeImmutable())
                            ->sub(new \DateInterval(self::EXPIRATION_INTERVAL))
                            ->modify('+1 day')
                    );
                $value->method('getDownloadLink')
                    ->willReturn(null);

                $constraint = $testCase->createMock(ContainsReportNotExpiredDownloadLink::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                return [$value, $constraint, $executionContext];
            },
        ];
    }

    private function createValidator(): ContainsReportNotExpiredDownloadLinkValidator
    {
        return new ContainsReportNotExpiredDownloadLinkValidator(self::EXPIRATION_INTERVAL);
    }
}
