<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\provider;

use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\form\FormControlInterface;
use uiawesome\html\field\FieldPart;
use uiawesome\html\field\tests\{ControlTest, FormTest};
use uiawesome\html\field\tests\support\{Slug, Topic};
use uiawesome\html\form\{
    CheckboxList,
    InputCheckbox,
    InputColor,
    InputDate,
    InputDateTimeLocal,
    InputEmail,
    InputFile,
    InputMonth,
    InputNumber,
    InputPassword,
    InputRadio,
    InputRange,
    InputSearch,
    InputTel,
    InputText,
    InputTime,
    InputUrl,
    InputWeek,
    RadioList,
    Select,
    TextArea,
};
use uiawesome\model\form\InputType;

/**
 * Data provider for {@see ControlTest} and {@see FormTest} test cases.
 *
 * Provides the markup of every control, and the control of every kind of value.
 */
final class ControlProvider
{
    /**
     * @phpstan-return iterable<string, array{mixed, string}>
     */
    public static function checkboxValues(): iterable
    {
        yield 'false' => [
            false,
            '',
        ];
        yield 'list' => [
            ['1'],
            '',
        ];
        yield 'null' => [
            null,
            '',
        ];
        yield 'text 0' => [
            '0',
            '',
        ];
        yield 'text 1' => [
            '1',
            ' checked',
        ];
        yield 'text on' => [
            'on',
            ' checked',
        ];
        yield 'true' => [
            true,
            ' checked',
        ];
    }

    /**
     * Every control, without its markup.
     *
     * @return iterable<string, array{class-string<BaseTag&FormControlInterface>}>
     */
    public static function classes(): iterable
    {
        foreach (self::controls() as $name => [$class]) {
            yield $name => [$class];
        }
    }

    /**
     * Every control with the same data, so each one shows the attributes that HTML allows for it.
     *
     * @return iterable<string, array{class-string<BaseTag&FormControlInterface>, string}>
     */
    public static function controls(): iterable
    {
        yield 'CheckboxList' => [
            CheckboxList::class,
            <<<HTML
            <fieldset aria-describedby="sample-a-help sample-a-error">
            <legend>
            Label
            </legend>
            <input name="Sample[a]" type="hidden" value="">
            <div id="sample-a">
            <input id="sample-a-0" name="Sample[a][]" type="checkbox" value="7" checked aria-invalid="true">
            <label for="sample-a-0">Seven</label>
            <input id="sample-a-1" name="Sample[a][]" type="checkbox" value="8" aria-invalid="true">
            <label for="sample-a-1">Eight</label>
            </div>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </fieldset>
            HTML,
        ];
        yield 'InputCheckbox' => [
            InputCheckbox::class,
            <<<HTML
            <div>
            <input id="sample-a" name="Sample[a]" type="checkbox" aria-describedby="sample-a-help sample-a-error" aria-invalid="true">
            <label for="sample-a">Label</label>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputColor' => [
            InputColor::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="color" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputDate' => [
            InputDate::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="date" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputDateTimeLocal' => [
            InputDateTimeLocal::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="datetime-local" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputEmail' => [
            InputEmail::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="email" value="7" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputFile' => [
            InputFile::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="file" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputMonth' => [
            InputMonth::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="month" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputNumber' => [
            InputNumber::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="number" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required step="any">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputPassword' => [
            InputPassword::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="password" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputRadio' => [
            InputRadio::class,
            <<<HTML
            <div>
            <input id="sample-a" name="Sample[a]" type="radio" aria-describedby="sample-a-help sample-a-error" required>
            <label for="sample-a">Label</label>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputRange' => [
            InputRange::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="range" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputSearch' => [
            InputSearch::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="search" value="7" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputTel' => [
            InputTel::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="tel" value="7" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputText' => [
            InputText::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="text" value="7" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputTime' => [
            InputTime::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="time" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputUrl' => [
            InputUrl::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="url" value="7" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'InputWeek' => [
            InputWeek::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="week" value="7" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'RadioList' => [
            RadioList::class,
            <<<HTML
            <fieldset role="radiogroup" aria-describedby="sample-a-help sample-a-error" aria-invalid="true">
            <legend>
            Label
            </legend>
            <div id="sample-a">
            <input id="sample-a-0" name="Sample[a]" type="radio" value="7" checked required>
            <label for="sample-a-0">Seven</label>
            <input id="sample-a-1" name="Sample[a]" type="radio" value="8" required>
            <label for="sample-a-1">Eight</label>
            </div>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </fieldset>
            HTML,
        ];
        yield 'Select' => [
            Select::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <select id="sample-a" name="Sample[a]" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" required>
            <option value="">
            Example
            </option>
            <option value="7" selected>
            Seven
            </option>
            <option value="8">
            Eight
            </option>
            </select>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
        yield 'TextArea' => [
            TextArea::class,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <textarea id="sample-a" name="Sample[a]" maxlength="9" aria-describedby="sample-a-help sample-a-error" aria-invalid="true" placeholder="Example" required minlength="1">7</textarea>
            <div id="sample-a-help">
            Help.
            </div>
            <div id="sample-a-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
    }

    /**
     * @phpstan-return iterable<string, array{class-string<BaseTag&FormControlInterface>}>
     */
    public static function controlsOfOneValue(): iterable
    {
        yield 'InputPassword' => [
            InputPassword::class,
        ];
        yield 'InputRadio' => [
            InputRadio::class,
        ];
        yield 'InputText' => [
            InputText::class,
        ];
        yield 'RadioList' => [
            RadioList::class,
        ];
        yield 'TextArea' => [
            TextArea::class,
        ];
    }

    /**
     * @return iterable<string, array{class-string<BaseTag&FormControlInterface>, FieldPart}>
     */
    public static function parts(): iterable
    {
        yield 'checkbox' => [InputCheckbox::class, FieldPart::CONTROL_CHECKBOX];
        yield 'checkbox list' => [CheckboxList::class, FieldPart::CONTROL_CHECKBOX];
        yield 'color' => [InputColor::class, FieldPart::CONTROL_COLOR];
        yield 'date' => [InputDate::class, FieldPart::CONTROL];
        yield 'file' => [InputFile::class, FieldPart::CONTROL_FILE];
        yield 'radio' => [InputRadio::class, FieldPart::CONTROL_RADIO];
        yield 'radio list' => [RadioList::class, FieldPart::CONTROL_RADIO];
        yield 'range' => [InputRange::class, FieldPart::CONTROL_RANGE];
        yield 'select' => [Select::class, FieldPart::CONTROL_SELECT];
        yield 'text' => [InputText::class, FieldPart::CONTROL];
        yield 'text area' => [TextArea::class, FieldPart::CONTROL];
    }

    /**
     * @phpstan-return iterable<string, array{InputType, string|null, string|null, string}>
     */
    public static function steps(): iterable
    {
        yield 'datetime local with step 1 in the default control' => [
            InputType::DATETIME_LOCAL,
            '1',
            null,
            ' step="1"',
        ];
        yield 'number with no step in the default control' => [
            InputType::NUMBER,
            null,
            null,
            '',
        ];
        yield 'number with step any in InputRange' => [
            InputType::NUMBER,
            'any',
            InputRange::class,
            ' step="any"',
        ];
        yield 'number with step any in InputText' => [
            InputType::NUMBER,
            'any',
            InputText::class,
            '',
        ];
        yield 'number with step any in the default control' => [
            InputType::NUMBER,
            'any',
            null,
            ' step="any"',
        ];
        yield 'text with no step in InputNumber' => [
            InputType::TEXT,
            null,
            InputNumber::class,
            ' step="any"',
        ];
        yield 'text with no step in InputRange' => [
            InputType::TEXT,
            null,
            InputRange::class,
            '',
        ];
        yield 'time with no step in the default control' => [
            InputType::TIME,
            null,
            null,
            '',
        ];
        yield 'time with step 1 in InputText' => [
            InputType::TIME,
            '1',
            InputText::class,
            '',
        ];
        yield 'time with step 1 in the default control' => [
            InputType::TIME,
            '1',
            null,
            ' step="1"',
        ];
    }

    /**
     * Every kind of value that the model suggests, without a control of the caller.
     *
     * @return iterable<string, array{InputType, mixed, string}>
     */
    public static function types(): iterable
    {
        yield 'checkbox' => [
            InputType::CHECKBOX,
            true,
            <<<HTML
            <div>
            <input name="Sample[a]" type="hidden" value="0">
            <input id="sample-a" name="Sample[a]" type="checkbox" value="1" checked>
            <label for="sample-a">Label</label>
            </div>
            HTML,
        ];
        yield 'date' => [
            InputType::DATE,
            '2026-12-31',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="date" value="2026-12-31">
            </div>
            HTML,
        ];
        yield 'datetime-local' => [
            InputType::DATETIME_LOCAL,
            '2026-12-31T10:30',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="datetime-local" value="2026-12-31T10:30">
            </div>
            HTML,
        ];
        yield 'file' => [
            InputType::FILE,
            'Ada',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="file">
            </div>
            HTML,
        ];
        yield 'month' => [
            InputType::MONTH,
            '2026-12',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="month" value="2026-12">
            </div>
            HTML,
        ];
        yield 'number' => [
            InputType::NUMBER,
            4.5,
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="number" value="4.5">
            </div>
            HTML,
        ];
        yield 'password' => [
            InputType::PASSWORD,
            'Ada',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="password">
            </div>
            HTML,
        ];
        yield 'select' => [
            InputType::SELECT,
            'news',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <select id="sample-a" name="Sample[a]">
            <option value="">
            </option>
            <option value="news" selected>
            News
            </option>
            <option value="offers">
            Offers
            </option>
            </select>
            </div>
            HTML,
        ];
        yield 'text' => [
            InputType::TEXT,
            'Ada',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="text" value="Ada">
            </div>
            HTML,
        ];
        yield 'time' => [
            InputType::TIME,
            '10:30',
            <<<HTML
            <div>
            <label for="sample-a">Label</label>
            <input id="sample-a" name="Sample[a]" type="time" value="10:30">
            </div>
            HTML,
        ];
    }

    /**
     * Values as a host can give them, and the attribute that a text control shows.
     *
     * @return iterable<string, array{mixed, string}>
     */
    public static function values(): iterable
    {
        yield 'array where a text is expected' => [['x'], ''];
        yield 'empty text' => ['', ''];
        yield 'enum' => [Topic::NEWS, ' value="news"'];
        yield 'float' => [1.5, ' value="1.5"'];
        yield 'markup' => ['"><script>', ' value="&quot;&gt;&lt;script&gt;"'];
        yield 'no value' => [null, ''];
        yield 'value object with a string form' => [new Slug('hello'), ' value="hello"'];
        yield 'zero' => [0, ' value="0"'];
        yield 'zero as a text' => ['0', ' value="0"'];
    }
}
