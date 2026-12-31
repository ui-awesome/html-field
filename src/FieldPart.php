<?php

declare(strict_types=1);

namespace uiawesome\html\field;

use uiawesome\html\core\contracts\form\FormControlInterface;
use uiawesome\html\form\{
    CheckboxList,
    InputCheckbox,
    InputColor,
    InputFile,
    InputRadio,
    InputRange,
    RadioList,
    Select,
};

/**
 * Lists the parts of a field that a theme answers for.
 *
 * Every part is one element, or a state of the control, so an answer is CSS classes or attributes. The closure of a
 * recipe does not run, because a part is not a component.
 */
enum FieldPart
{
    /**
     * Element around a checkbox or a radio button and its label, rendered only when it has attributes.
     */
    case CHOICE;
    /**
     * Label of a checkbox or a radio button.
     */
    case CHOICE_LABEL;
    /**
     * Control in which a person types, such as a text, a number, a date or a text area.
     */
    case CONTROL;
    /**
     * Checkbox, also each one of a list.
     */
    case CONTROL_CHECKBOX;
    /**
     * Color picker.
     */
    case CONTROL_COLOR;
    /**
     * File picker.
     */
    case CONTROL_FILE;
    /**
     * Radio button, also each one of a list.
     */
    case CONTROL_RADIO;
    /**
     * Slider.
     */
    case CONTROL_RANGE;
    /**
     * Select.
     */
    case CONTROL_SELECT;
    /**
     * Element with the errors.
     */
    case ERROR;
    /**
     * Element with the hint.
     */
    case HINT;
    /**
     * Element around the control and its prefix and suffix, rendered only when it has attributes.
     */
    case INPUT_GROUP;
    /**
     * State of a control whose value is not valid, added to its other part.
     */
    case INVALID;
    /**
     * Label of a control that is not a checkbox or a radio button.
     */
    case LABEL;
    /**
     * Label of a list of checkboxes or radio buttons.
     */
    case LEGEND;
    /**
     * Text before the control.
     */
    case PREFIX;
    /**
     * `<span>` around a slider, rendered only when it has attributes, for a stylesheet or a script that draws its track.
     */
    case RANGE;
    /**
     * Text after the control.
     */
    case SUFFIX;
    /**
     * State of a control whose submitted value is valid, added to its other part.
     */
    case VALID;
    /**
     * Element around the whole field.
     */
    case WRAPPER;

    /**
     * Returns the part that a control represents.
     *
     * @param FormControlInterface $control Control of the field.
     *
     * @return self Part of the control, or of each control of a list.
     */
    public static function ofControl(FormControlInterface $control): self
    {
        return match (true) {
            $control instanceof CheckboxList, $control instanceof InputCheckbox => self::CONTROL_CHECKBOX,
            $control instanceof InputColor => self::CONTROL_COLOR,
            $control instanceof InputFile => self::CONTROL_FILE,
            $control instanceof InputRadio, $control instanceof RadioList => self::CONTROL_RADIO,
            $control instanceof InputRange => self::CONTROL_RANGE,
            $control instanceof Select => self::CONTROL_SELECT,
            default => self::CONTROL,
        };
    }
}
