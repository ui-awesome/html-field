<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\support;

use uiawesome\model\attribute\Range;

/**
 * Nested object of the account.
 */
final readonly class Address
{
    public function __construct(
        #[Range(max: 40)]
        public string $city,
        public string $street = '',
    ) {}
}
