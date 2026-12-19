<?php

declare(strict_types=1);

namespace UIAwesome\Html\Field\Exception;

use InvalidArgumentException;

/**
 * Thrown when no form control is registered for a semantic component context.
 */
final class ControlNotFound extends InvalidArgumentException
{
    /**
     * Creates an exception identifying the component without a registered control.
     *
     * @param string $component Semantic component name without a registered control.
     */
    public function __construct(string $component)
    {
        parent::__construct(
            Message::CONTROL_NOT_FOUND->getMessage($component),
        );
    }
}
