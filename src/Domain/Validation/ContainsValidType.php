<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidType extends Constraint
{
    public const WRONG_TYPE_ERROR = '8011960f-0a63-46ac-ab52-5a4d8b033aa4';

    public string $message = 'Invalid type. Expected values: [%s].';

    /**
     * @param array<string|\BackedEnum> $expectedTypes
     */
    public function __construct(
        public array $expectedTypes,
        $options = null,
        ?array $groups = null,
        $payload = null
    ) {
        parent::__construct($options, $groups, $payload);
    }
}
