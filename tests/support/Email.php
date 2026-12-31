<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\support;

use InvalidArgumentException;

use function filter_var;

/**
 * Value object with a rule, whose text is a public property.
 */
final readonly class Email
{
    public function __construct(public string $value)
    {
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Enter a complete address, such as name@example.com.');
        }
    }
}
