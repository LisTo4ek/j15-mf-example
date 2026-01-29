<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiReportController;

use App\Entity\Enum\ReportType;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture;
use App\Tests\DataFixtures\Report\ReportAbstractFixture;
use App\Tests\Mock\Service\UserService\MockUserService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class GenerateActionTest extends FixtureAwareTestCase
{
    #[Test]
    #[DataProvider('reportTypeDataProvider')]
    public function generateWhenUserNotAuthenticateWillReturnResponseCode401(
        ReportType $reportType,
    ): void {
        $this->doRequest($reportType->value);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    #[DataProvider('reportTypeDataProvider')]
    public function generateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(
        ReportType $reportType,
    ): void {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($reportType->value);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function generateWhenReportTypeNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest('test');

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    #[DataProvider('reportTypeDataProvider')]
    public function generateWhenRequestHasNoUserWillReturnResponseCode403(
        ReportType $typeType,
    ): void {
        $this->doLoginWithToken('wrong_token;;;', [Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_GENERATE]);
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_GENERATE]);
        $this->doRequest($typeType->value, []);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('unprocessableRequestDataProvider')]
    public function generateWhenRequestIsUnprocessableWillReturnResponseCode412(
        ReportType $reportType,
        array $bodyParams,
    ): void {
        $this->addFixture(ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::class);
        $this->executeFixtures();

        $accessToken = MockUserService::createValidAccessToken(
            ReportAbstractFixture::USER_ID,
            ReportAbstractFixture::USER_EMAIL,
            ReportAbstractFixture::USER_NAME
        );
        $this->doLoginWithToken($accessToken, [Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_GENERATE]);
        $this->doRequest($reportType->value, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('validRequestDataProvider')]
    public function generateWhenRequestIsValidWillReturnResponseCode201(
        ReportType $reportType,
        array $bodyParams,
    ): void {
        $this->addFixture(ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::class);
        $this->executeFixtures();

        $accessToken = MockUserService::createValidAccessToken(
            ReportAbstractFixture::USER_ID,
            ReportAbstractFixture::USER_EMAIL,
            ReportAbstractFixture::USER_NAME
        );
        $this->doLoginWithToken($accessToken, [Role::ROLE_USER, Role::ROLE_ADMIN_REPORTS_GENERATE]);
        $this->doRequest($reportType->value, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    /**
     * @return iterable<string, array{ReportType}>
     */
    public static function reportTypeDataProvider(): iterable
    {
        foreach (ReportType::cases() as $reportType) {
            yield "with report type $reportType->value" => [$reportType];
        }
    }

    public static function unprocessableRequestDataProvider(): iterable
    {
        foreach (ReportType::cases() as $reportType) {
            match ($reportType) {
                ReportType::CHARGES => yield "with report type $reportType->value" => [
                    $reportType,
                    [
                        'parameters' => [
                            'created_from' => '2021-01-01',
                            'created_to' => '2021-01-01',
                        ],
                    ],
                ]
            };
        }
    }

    public static function validRequestDataProvider(): iterable
    {
        foreach (ReportType::cases() as $reportType) {
            match ($reportType) {
                ReportType::CHARGES => yield "with report type $reportType->value" => [
                    $reportType,
                    [
                        'parameters' => [
                            'date_from' => '2021-01-01 00:00:00',
                            'date_to' => (new \DateTimeImmutable())
                                ->add(new \DateInterval('P1D'))
                                ->format('Y-m-d H:i:s'),
                        ],
                    ],
                ]
            };
        }
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(string $reportType, array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            "/api/admin/reports/$reportType",
            $bodyParams,
        );
    }
}
