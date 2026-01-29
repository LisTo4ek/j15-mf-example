<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\Admin\ApiAdminReport;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

class ApiAdminReportResponse extends ApiResponse
{
    public function __construct(
        #[JMS\Inline]
        protected readonly ApiAdminReport $data,
        protected readonly ?string $downloadLink = null,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($code);
    }

    public function getData(): ApiAdminReport
    {
        return $this->data;
    }

    public function getDownloadLink(): ?string
    {
        return $this->downloadLink;
    }
}
