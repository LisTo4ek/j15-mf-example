<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Report;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsReportNotExpiredDownloadLinkValidator extends ConstraintValidator
{
    private readonly \DateInterval $expirationInterval;

    /**
     * @throws \DateMalformedIntervalStringException
     */
    public function __construct(
        #[Autowire(env: 'REPORTS_DOWNLOAD_LINK_EXPIRATION_INTERVAL')]
        string $expirationInterval,
    ) {
        $this->expirationInterval = new \DateInterval($expirationInterval);
    }

    /**
     * @throws \DateMalformedIntervalStringException
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsReportNotExpiredDownloadLink) {
            throw new UnexpectedTypeException($constraint, ContainsReportNotExpiredDownloadLink::class);
        }

        if (!$value instanceof Report) {
            return;
        }

        $this->validateReport($value, $constraint);
    }

    private function validateReport(Report $report, ContainsReportNotExpiredDownloadLink $constraint): void
    {
        if (!$report->getLinkSentAt()) {
            return;
        }

        $expirationTime = $report->getLinkSentAt()->add($this->expirationInterval);
        $now = new \DateTimeImmutable();

        if ($expirationTime <= $now || $report->getDownloadLink() === null) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::REPORT_EXPIRED_DOWNLOAD_LINK_ERROR)
                ->addViolation();
        }
    }
}
