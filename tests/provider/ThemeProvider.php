<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\provider;

use Stringable;
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\field\tests\support\{Slug, Topic};
use uiawesome\html\field\tests\ThemeTest;
use uiawesome\html\form\{InputColor, InputFile, InputRange, RadioList, Select};
use uiawesome\model\form\{Field as FieldData, InputType};
use uiawesome\theme\Theme;
use UnitEnum;

use function strtolower;

/**
 * Data provider for {@see ThemeTest} test cases.
 *
 * Provides fields that together have every part of {@see FieldPart}.
 */
final class ThemeProvider
{
    /**
     * @return iterable<string, array{list<string>|string|Stringable|UnitEnum}>
     */
    public static function classes(): iterable
    {
        yield 'enum' => [Topic::NEWS];
        yield 'list' => [['news']];
        yield 'string' => ['news'];
        yield 'stringable' => [new Slug('news')];
    }

    /**
     * @return iterable<string, array{Field, string}>
     */
    public static function fields(): iterable
    {
        $options = ['a' => 'A'];

        yield 'checkbox' => [
            Field::tag()->field(new FieldData('gift', 'Gift', type: InputType::CHECKBOX, valid: true)),
            <<<HTML
            <div class="wrapper">
            <div class="choice">
            <input name="gift" type="hidden" value="0">
            <input class="control_checkbox valid" id="gift" name="gift" type="checkbox" value="1">
            <label class="choice_label" for="gift">Gift</label>
            </div>
            </div>
            HTML,
        ];
        yield 'checkbox list' => [
            Field::tag()->field(
                new FieldData(
                    'tags',
                    'Tags',
                    type: InputType::SELECT,
                    multiple: true,
                    options: $options,
                    errors: ['Wrong.'],
                ),
            ),
            <<<HTML
            <fieldset class="wrapper" aria-describedby="tags-error">
            <legend class="legend">
            Tags
            </legend>
            <input name="tags" type="hidden" value="">
            <div id="tags">
            <div class="choice">
            <input class="control_checkbox invalid" id="tags-0" name="tags[]" type="checkbox" value="a" aria-invalid="true">
            <label class="choice_label" for="tags-0">A</label>
            </div>
            </div>
            <div class="error" id="tags-error">
            Wrong.
            </div>
            </fieldset>
            HTML,
        ];
        yield 'color' => [
            Field::tag()->field(new FieldData('a'))->control(InputColor::class),
            <<<HTML
            <div class="wrapper">
            <input class="control_color" id="a" name="a" type="color">
            </div>
            HTML,
        ];
        yield 'file' => [
            Field::tag()->field(new FieldData('a'))->control(InputFile::class),
            <<<HTML
            <div class="wrapper">
            <input class="control_file" id="a" name="a" type="file">
            </div>
            HTML,
        ];
        yield 'radio list' => [
            Field::tag()
                ->field(new FieldData('tag', 'Tag', options: $options, valid: true))
                ->control(RadioList::class),
            <<<HTML
            <fieldset class="wrapper" role="radiogroup">
            <legend class="legend">
            Tag
            </legend>
            <div id="tag">
            <div class="choice">
            <input class="control_radio valid" id="tag-0" name="tag" type="radio" value="a">
            <label class="choice_label" for="tag-0">A</label>
            </div>
            </div>
            </fieldset>
            HTML,
        ];
        yield 'range' => [
            Field::tag()->field(new FieldData('a'))->control(InputRange::class),
            <<<HTML
            <div class="wrapper">
            <span class="range"><input class="control_range" id="a" name="a" type="range"></span>
            </div>
            HTML,
        ];
        yield 'select' => [
            Field::tag()->field(new FieldData('a', valid: true))->control(Select::class),
            <<<HTML
            <div class="wrapper">
            <select class="control_select valid" id="a" name="a">
            <option value="">
            </option>
            </select>
            </div>
            HTML,
        ];
        yield 'text with a hint, errors, a prefix and a suffix' => [
            Field::tag()
                ->field(new FieldData('price', 'Price', 'Without taxes.', errors: ['Wrong.']))
                ->prefix('$')
                ->suffix('USD'),
            <<<HTML
            <div class="wrapper">
            <label class="label" for="price">Price</label>
            <div class="input_group">
            <span class="prefix">$</span>
            <input class="control invalid" id="price" name="price" type="text" aria-describedby="price-help price-error" aria-invalid="true">
            <span class="suffix">USD</span>
            </div>
            <div class="hint" id="price-help">
            Without taxes.
            </div>
            <div class="error" id="price-error">
            Wrong.
            </div>
            </div>
            HTML,
        ];
    }

    /**
     * Returns a theme whose answer for a part is the name of the part.
     */
    public static function theme(): Theme
    {
        return Theme::of(FieldPart::class, static fn(FieldPart $part): string => strtolower($part->name));
    }
}
