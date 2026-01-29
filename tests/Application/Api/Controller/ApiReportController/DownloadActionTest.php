<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiReportController;

use App\Entity\Report;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Report\ReportAbstractFixture;
use App\Tests\DataFixtures\Report\ReportChargesDownloadedFixture;
use App\Tests\DataFixtures\Report\ReportChargesFailureFixture;
use App\Tests\DataFixtures\Report\ReportChargesGeneratedFixture;
use App\Tests\DataFixtures\Report\ReportChargesInProgressFixture;
use App\Tests\DataFixtures\Report\ReportChargesLinkSentFixture;
use App\Tests\DataFixtures\Report\ReportChargesLinkSentExpiredFixture;
use App\Tests\DataFixtures\Report\ReportChargesScheduledFixture;
use App\Tests\Mock\Service\UserService\MockUserService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class DownloadActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function downloadWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest('testCode');

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function downloadWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(ReportChargesScheduledFixture::class);
        $this->executeFixtures();

        /** @var Report $report */
        $report = $this->getReference(ReportChargesScheduledFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($report->getCode());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function downloadWhenReportNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_DOWNLOAD]);
        $this->doRequest('testCode');

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    #[DataProvider('notMatchUserDataDataProvider')]
    public function downloadWhenUserDataDoesNotMatchReportDataWillReturnResponseCode403(
        string $accessToken,
    ): void {
        $this->addFixture(ReportChargesScheduledFixture::class);
        $this->executeFixtures();

        /** @var Report $report */
        $report = $this->getReference(ReportChargesScheduledFixture::REFERENCE);

        $this->doLoginWithToken($accessToken, [Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_DOWNLOAD]);
        $this->doRequest($report->getCode());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    #[DataProvider('unprocessableRequestDataProvider')]
    public function downloadWhenRequestIsUnprocessableWillReturnResponseCode422(
        string $fixtureClass,
        string $fixtureReference,
        string $accessToken,
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var Report $report */
        $report = $this->getReference($fixtureReference);

        $this->doLoginWithToken($accessToken, [Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_DOWNLOAD]);
        $this->doRequest($report->getCode());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function downloadWillReturnResponseCode200(): void
    {
        $this->addFixture(ReportChargesLinkSentFixture::class);
        $this->executeFixtures();

        /** @var Report $report */
        $report = $this->getReference(ReportChargesLinkSentFixture::REFERENCE);

        $accessToken = self::createValidAccessToken(
            ReportAbstractFixture::USER_ID,
            ReportAbstractFixture::USER_EMAIL,
        );

        $this->doLoginWithToken($accessToken, [Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_DOWNLOAD]);
        $this->doRequest($report->getCode());

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function notMatchUserDataDataProvider(): iterable
    {
        yield 'without access token' => [
            '',
        ];

        yield 'wrong access token' => [
            'wrong_token;;;',
        ];

        yield 'wrong user_id' => [
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID . '_wrong',
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];

        yield 'wrong user_email' => [
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                'wrong_' . ReportAbstractFixture::USER_EMAIL,
            ),
        ];
    }

    /**
     * @return iterable<string, array{0: class-string, 1: string, 2: string}>
     */
    public static function unprocessableRequestDataProvider(): iterable
    {
        yield 'report with status scheduled' => [
            ReportChargesScheduledFixture::class,
            ReportChargesScheduledFixture::REFERENCE,
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];

        yield 'report with status in_progress' => [
            ReportChargesInProgressFixture::class,
            ReportChargesInProgressFixture::REFERENCE,
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];

        yield 'report with status failure' => [
            ReportChargesFailureFixture::class,
            ReportChargesFailureFixture::REFERENCE,
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];

        yield 'report with status generated' => [
            ReportChargesGeneratedFixture::class,
            ReportChargesGeneratedFixture::REFERENCE,
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];

        yield 'report with status downloaded' => [
            ReportChargesDownloadedFixture::class,
            ReportChargesDownloadedFixture::REFERENCE,
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];

        yield 'report with expired link' => [
            ReportChargesLinkSentExpiredFixture::class,
            ReportChargesLinkSentExpiredFixture::REFERENCE,
            self::createValidAccessToken(
                ReportAbstractFixture::USER_ID,
                ReportAbstractFixture::USER_EMAIL,
            ),
        ];
    }

    private function doRequest(string $reportCode): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            "/api/admin/reports/download/$reportCode",
        );
    }

    private static function createValidAccessToken(
        string $userId,
        string $userEmail,
    ): string {
        return MockUserService::createValidAccessToken($userId, $userEmail, ReportAbstractFixture::USER_NAME);
    }
}
