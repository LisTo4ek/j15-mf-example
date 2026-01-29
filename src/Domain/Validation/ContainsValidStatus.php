<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidStatus extends Constraint
{
    public const WRONG_STATUS_ERROR = '40f37fdf-d7cd-44ef-93c4-f33f890bbed5';

    public string $message = 'Invalid status. Expected values: [%s].';

    /**
     * @param array<string|\BackedEnum> $expectedStatuses
     */
    public function __construct(
        public array $expectedStatuses,
        $options = null,
        ?array $groups = null,
        $payload = null
    ) {
        parent::__construct($options, $groups, $payload);
    }
}
