<?php

declare(strict_types=1);

namespace uiawesome\html\field\exception;

use function sprintf;

/**
 * Defines exception message templates.
 *
 * Use {@see Message::getMessage()} to format the template with `sprintf()` arguments.
 */
enum Message: string
{
    /**
     * Error when a field is rendered before it receives its data.
     */
    case DATA_NOT_SET = "Field has no data to render; call 'field()' first.";

    /**
     * Error when one control has to show a nested object or a list of values.
     */
    case ONE_CONTROL_IS_NOT_ENOUGH = "Field '%s' holds several values, which one control cannot show; render each one.";

    /**
     * Returns the message with its arguments.
     *
     * @param string ...$arguments Values for the placeholders of the template, in order.
     *
     * @return string Formatted message.
     */
    public function getMessage(string ...$arguments): string
    {
        return sprintf($this->value, ...$arguments);
    }
}
