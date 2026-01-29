<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Manager\ReportManager;
use App\Api\Request\ApiAdminReportGenerateRequest;
use App\Api\Response\Resource\Admin\ApiAdminReport;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportLogicException;
use App\Domain\Report\GenerateProcessor\GenerateProcessorRegistry;
use App\Domain\Report\Message\CreateMessage;
use App\Domain\Report\Message\DownloadMessage;
use App\Entity\Enum\ReportStatus;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use App\Service\UserService\Response\UserProfileResponse;
use App\Service\UserService\UserService;
use AutoMapperPlus\AutoMapper;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class ReportManagerTest extends TestCase
{
    private AutoMapper|MockObject|null $mapper;
    private MessageBusInterface|MockObject|null $bus;
    private UserService|MockObject|null $userService;
    private Security|MockObject|null $security;
    private GenerateProcessorRegistry|MockObject|null $generatorProcessor;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->mapper = $this->createMock(AutoMapper::class);
        $this->bus = $this->createMock(MessageBusInterface::class);
        $this->userService = $this->createMock(UserService::class);
        $this->security = $this->createMock(Security::class);
        $this->generatorProcessor = $this->createMock(GenerateProcessorRegistry::class);
    }

    protected function tearDown(): void
    {
        $this->mapper = null;
        $this->bus = null;
        $this->userService = null;
        $this->security = null;
        $this->generatorProcessor = null;

        parent::tearDown();
    }

    /**
     * @throws UnregisteredMappingException
     * @throws Exception
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     * @throws ReportLogicException
     */
    public function testGenerateAction(): void
    {
        $accessToken = 'access-token';
        $user = new ReportUser('1', 'name', 'email');

        $token = $this->createMock(TokenInterface::class);
        $token->method('getUserIdentifier')
            ->willReturn($accessToken);

        $this->security->expects(self::once())
            ->method('getToken')
            ->willReturn($token);

        $userProfile = new UserProfileResponse(
            $user->getId(),
            $user->getEmail(),
            $user->getName(),
            true,
        );

        $this->userService->expects(self::once())
            ->method('getUserProfile')
            ->with($accessToken)
            ->willReturn($userProfile);

        $apiRequest = $this->createMock(ApiAdminReportGenerateRequest::class);
        $reportType = ReportType::CHARGES;

        $apiAdminReport = new ApiAdminReport(1, $reportType->value, ReportStatus::SCHEDULED->value);
        $dto = $this->createMock(ParametersDtoInterface::class);
        $createMessage = new CreateMessage(
            $reportType,
            $user,
            $dto,
        );

        $this->generatorProcessor->expects(self::once())
            ->method('getParametersDtoClass')
            ->with($reportType)
            ->willReturn(ParametersDtoInterface::class);

        $this->mapper->expects(self::exactly(2))
            ->method('map')
            ->willReturnOnConsecutiveCalls(
                $dto,
                $apiAdminReport,
            );

        $report = $this->createMock(Report::class);
        $envelope = new Envelope($createMessage, [
            new HandledStamp(HandlerResultDto::ok($report), 'handler'),
        ]);

        $this->bus->expects(self::once())
            ->method('dispatch')
            ->willReturn($envelope);

        $result = $this->createService()->generateAction($reportType->value, $apiRequest);

        self::assertEquals($apiAdminReport, $result->getData());
        self::assertNull($result->getDownloadLink());
        self::assertEquals(201, $result->getCode());
    }

    /**
     * @throws UnregisteredMappingException
     * @throws Exception
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function testDownloadAction(): void
    {
        $accessToken = 'access-token';
        $user = new ReportUser('1', 'name', 'email');
        $link = 'https://example.com';

        $token = $this->createMock(TokenInterface::class);
        $token->method('getUserIdentifier')
            ->willReturn($accessToken);

        $this->security->expects(self::once())
            ->method('getToken')
            ->willReturn($token);

        $userProfile = new UserProfileResponse(
            $user->getId(),
            $user->getEmail(),
            $user->getName(),
            true,
        );

        $this->generatorProcessor->expects(self::never())
            ->method('getParametersDtoClass');

        $this->userService->expects(self::once())
            ->method('getUserProfile')
            ->with($accessToken)
            ->willReturn($userProfile);

        $report = $this->createMock(Report::class);
        $report->method('getUser')
            ->willReturn($user);

        $message = DownloadMessage::create($report);

        $envelope = new Envelope($message, [
            new HandledStamp(HandlerResultDto::ok($link), 'handler'),
        ]);

        $this->bus->expects(self::once())
            ->method('dispatch')
            ->with($message)
            ->willReturn($envelope);

        $apiAdminReport = new ApiAdminReport(1, ReportType::CHARGES->value, ReportStatus::DOWNLOADED->value);

        $this->mapper->expects(self::once())
            ->method('map')
            ->with($report, ApiAdminReport::class)
            ->willReturn($apiAdminReport);

        $result = $this->createService()->downloadAction($report);

        self::assertEquals($apiAdminReport, $result->getData());
        self::assertEquals($link, $result->getDownloadLink());
        self::assertEquals(200, $result->getCode());
    }

    private function createService(): ReportManager
    {
        return new ReportManager(
            $this->mapper,
            new MessageBusProcessor($this->bus),
            $this->userService,
            $this->security,
            $this->generatorProcessor,
        );
    }
}
