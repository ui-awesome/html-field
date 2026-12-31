<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\support;

use Override;
use Stringable;

/**
 * Value object whose text is its string form.
 */
final readonly class Slug implements Stringable
{
    public function __construct(private string $text) {}

    #[Override]
    public function __toString(): string
    {
        return $this->text;
    }
}
