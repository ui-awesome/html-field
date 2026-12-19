<?php

declare(strict_types=1);

namespace UIAwesome\Html\Field\Exception;

use InvalidArgumentException;

/**
 * Thrown when the configured form model property does not exist.
 */
final class AttributeNotSet extends InvalidArgumentException
{
    /**
     * Creates an exception identifying the missing form model property.
     *
     * @param string $property Name of the missing form model property.
     */
    public function __construct(string $property)
    {
        parent::__construct(
            Message::ATTRIBUTE_NOT_SET->getMessage($property),
        );
    }
}
