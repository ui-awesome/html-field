<?php

declare(strict_types=1);

namespace UIAwesome\Html\Field\Exception;

use UnexpectedValueException;

/**
 * Thrown when a registered factory definition does not create a form control.
 */
final class InvalidControl extends UnexpectedValueException
{
    /**
     * Creates an exception identifying the component and the incompatible result type.
     *
     * @param string $component Semantic component name whose definition misbehaved.
     * @param string $type Type actually returned by the definition.
     */
    public function __construct(string $component, string $type)
    {
        parent::__construct(
            Message::INVALID_CONTROL_RETURNED->getMessage($component, $type),
        );
    }
}
