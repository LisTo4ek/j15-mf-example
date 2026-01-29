<?php

declare(strict_types=1);

namespace App\Api\Manager;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Api\Manager\Processor\MessageBusProcessor;
use App\Api\Request\ApiAdminReportGenerateRequest;
use App\Api\Response\ApiAdminReportResponse;
use App\Api\Response\Resource\Admin\ApiAdminReport;
use App\Domain\Report\Exception\ReportLogicException;
use App\Domain\Report\GenerateProcessor\GenerateProcessorRegistry;
use App\Domain\Report\Message\CreateMessage;
use App\Domain\Report\Message\DownloadMessage;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use App\Service\UserService\UserService;
use AutoMapperPlus\AutoMapper;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Messenger\Exception\ExceptionInterface;

final readonly class ReportManager
{
    /**
     * @param AutoMapper $mapper
     */
    public function __construct(
        private AutoMapperInterface $mapper,
        private MessageBusProcessor $processor,
        private UserService $userService,
        private Security $security,
        private GenerateProcessorRegistry $generatorProcessor,
    ) {
    }

    /**
     * @throws ConfigurationMessageBusException
     * @throws UnregisteredMappingException
     * @throws ApiUnprocessableEntityException
     * @throws ExceptionInterface
     * @throws ReportLogicException
     */
    public function generateAction(
        string $reportType,
        ApiAdminReportGenerateRequest $apiRequest,
    ): ApiAdminReportResponse {
        $reportUser = $this->getTokenReportUser();
        if (!$reportUser) {
            throw new AccessDeniedHttpException('Access denied.');
        }

        $reportType = ReportType::from($reportType);
        $dtoClass = $this->generatorProcessor->getParametersDtoClass($reportType);
        $dto = $this->mapper->map($apiRequest->getParameters(), $dtoClass);

        $message = new CreateMessage(
            $reportType,
            $reportUser,
            $dto,
        );

        $report = $this->processor->dispatch($message);
        if (!$report instanceof Report) {
            throw new ConfigurationMessageBusException('Handler must return ' . Report::class);
        }

        $apiReport = $this->mapper->map($report, ApiAdminReport::class);

        return new ApiAdminReportResponse($apiReport, null, Response::HTTP_CREATED);
    }

    /**
     * @throws ConfigurationMessageBusException
     * @throws ApiUnprocessableEntityException
     * @throws ExceptionInterface
     * @throws AccessDeniedHttpException
     * @throws UnregisteredMappingException
     */
    public function downloadAction(Report $report): ApiAdminReportResponse
    {
        if (!$this->validateReportAccess($report->getUser())) {
            throw new AccessDeniedHttpException('Access denied.');
        }

        $message = DownloadMessage::create($report);

        $downloadLink = $this->processor->dispatch($message);

        if (!\is_string($downloadLink) || empty($downloadLink)) {
            throw new ConfigurationMessageBusException(
                'Handler for ' . DownloadMessage::class . ' must return string.'
            );
        }

        $apiReport = $this->mapper->map($report, ApiAdminReport::class);

        return new ApiAdminReportResponse($apiReport, $downloadLink);
    }

    private function getTokenReportUser(): ?ReportUser
    {
        $userToken = $this->security->getToken()?->getUserIdentifier();
        if (!$userToken) {
            return null;
        }

        $userProfile = $this->userService->getUserProfile($userToken);
        if (!$userProfile || !$userProfile->getIsActive()) {
            return null;
        }

        $names = \array_filter([$userProfile->getFirstName(), $userProfile->getLastName()]);

        return new ReportUser(
            $userProfile->getId(),
            \implode(' ', $names),
            $userProfile->getEmail(),
        );
    }

    private function validateReportAccess(ReportUser $reportUser): bool
    {
        $tokenReportUser = $this->getTokenReportUser();

        return $tokenReportUser !== null
            && $reportUser->getId() === $tokenReportUser->getId()
            && $reportUser->getEmail() === $tokenReportUser->getEmail();
    }
}
