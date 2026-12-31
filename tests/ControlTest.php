<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests;

use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, TestWith};
use PHPUnit\Framework\TestCase;
use stdClass;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\contracts\form\FormControlInterface;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\field\exception\Message;
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\field\tests\provider\ControlProvider;
use uiawesome\html\form\{
    CheckboxList,
    ChoiceItem,
    InputCheckbox,
    InputFile,
    InputNumber,
    InputPassword,
    InputRadio,
    InputRange,
    InputText,
    Option,
    RadioList,
    Select,
    TextArea,
};
use uiawesome\html\helper\exception\Message as HelperMessage;
use uiawesome\model\attribute\Range;
use uiawesome\model\form\{Field as FieldData, InputType};

use function substr_count;

/**
 * Unit tests for the controls that {@see Field} creates, and for the data that they show.
 *
 * {@see ControlProvider} for test case data providers.
 */
final class ControlTest extends TestCase
{
    public function testCheckboxListGivesItsFormToTheInputs(): void
    {
        $data = new FieldData(
            'topics',
            'Topics',
            type: InputType::SELECT,
            multiple: true,
            options: ['news' => 'News'],
        );

        self::assertSame(
            <<<HTML
            <fieldset>
            <legend>
            Topics
            </legend>
            <input name="topics" type="hidden" value="" form="order">
            <div id="topics">
            <input id="topics-0" name="topics[]" type="checkbox" value="news" form="order">
            <label for="topics-0">News</label>
            </div>
            </fieldset>
            HTML,
            Field::tag()->field($data)->attributes(['form' => 'order'])->render(),
            'Inputs must belong to the form, and the element around them has no form.',
        );
    }

    public function testCheckboxListShowsSeveralChoices(): void
    {
        $data = new FieldData(
            'Mail[topics]',
            'Topics',
            type: InputType::SELECT,
            required: true,
            multiple: true,
            options: [
                'news' => 'News',
                'offers' => 'Offers',
            ],
            value: ['offers'],
            valid: true,
        );

        self::assertSame(
            <<<HTML
            <fieldset>
            <legend>
            Topics
            </legend>
            <input name="Mail[topics]" type="hidden" value="">
            <div id="mail-topics">
            <input id="mail-topics-0" name="Mail[topics][]" type="checkbox" value="news">
            <label for="mail-topics-0">News</label>
            <input id="mail-topics-1" name="Mail[topics][]" type="checkbox" value="offers" checked>
            <label for="mail-topics-1">Offers</label>
            </div>
            </fieldset>
            HTML,
            Field::tag()
                ->field($data)
                ->render(),
            'No checkbox can be required, because each one could stay empty.',
        );
    }

    public function testCheckboxOfAnotherValueComparesItsOption(): void
    {
        $field = Field::tag()->control(InputCheckbox::tag()->value('dark'));

        self::assertSame(
            <<<HTML
            <div>
            <input id="theme" name="theme" type="checkbox" value="dark" checked>
            <label for="theme">Dark</label>
            </div>
            HTML,
            $field
                ->field(
                    new FieldData(
                        'theme',
                        'Dark',
                        value: 'dark',
                    ),
                )
                ->render(),
            'Only a yes or no has a hidden input.',
        );
        self::assertStringNotContainsString(
            'checked',
            $field
                ->field(
                    new FieldData(
                        'theme',
                        'Dark',
                        value: 'light',
                    ),
                )
                ->render(),
            'Another value must not check it.',
        );
    }

    #[DataProviderExternal(ControlProvider::class, 'checkboxValues')]
    public function testCheckboxReadsAYesOrNoLikeTheModel(mixed $value, string $checked): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <input name="gift" type="hidden" value="0">
            <input id="gift" name="gift" type="checkbox" value="1"{$checked}>
            <label for="gift">Gift</label>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'gift',
                        'Gift',
                        type: InputType::CHECKBOX,
                        required: true,
                        value: $value,
                    ),
                )
                ->render(),
            'Value of the option must not change, and a required answer is not a required yes.',
        );
    }

    /**
     * @param class-string<BaseTag&FormControlInterface> $control
     */
    #[DataProviderExternal(ControlProvider::class, 'controls')]
    public function testControlHasTheAttributesThatHtmlAllows(string $control, string $expected): void
    {
        $data = new FieldData(
            'Sample[a]',
            'Label',
            'Help.',
            'Example',
            required: true,
            options: ['7' => 'Seven', '8' => 'Eight'],
            constraints: [new Range(1, 9)],
            value: '7',
            errors: ['Wrong.'],
        );

        self::assertSame(
            $expected,
            Field::tag()
                ->field($data)
                ->control($control)
                ->render(),
            'Markup must have the data that applies.',
        );
    }

    /**
     * @param class-string<BaseTag&FormControlInterface> $control
     */
    #[DataProviderExternal(ControlProvider::class, 'parts')]
    public function testControlRepresentsAPart(string $control, FieldPart $part): void
    {
        self::assertSame(
            $part,
            FieldPart::ofControl($control::tag()),
            'Part must match the kind of control.',
        );
    }

    public function testControlWithAValueKeepsItsContent(): void
    {
        $button = new class extends BaseInline implements FormControlInterface, ValueInterface {
            use HasValue;

            protected function getTag(): Inline
            {
                return Inline::BUTTON;
            }
        };

        self::assertSame(
            <<<HTML
            <div>
            <button id="plan" name="plan" value="pro">Choose</button>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'plan',
                        value: 'pro',
                    ),
                )
                ->control($button->content('Choose'))
                ->render(),
            'Value must be the attribute, and the content must stay.',
        );
    }

    public function testFileFieldTakesSeveralFiles(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="photos">Photos</label>
            <input id="photos" name="photos[]" type="file" multiple required>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'photos',
                        'Photos',
                        type: InputType::FILE,
                        required: true,
                        multiple: true,
                        value: [new stdClass()],
                    ),
                )
                ->render(),
            'Value of a file must not be read.',
        );
    }

    public function testHiddenInputFollowsTheControl(): void
    {
        $data = new FieldData(
            'gift',
            'Gift',
            type: InputType::CHECKBOX,
        );

        self::assertSame(
            <<<HTML
            <div>
            <input name="gift" type="hidden" value="0" form="order" disabled>
            <input id="gift" name="gift" type="checkbox" value="1" form="order" disabled>
            <label for="gift">Gift</label>
            </div>
            HTML,
            Field::tag()
                ->field($data)
                ->attributes(
                    [
                        'disabled' => true,
                        'form' => 'order',
                    ],
                )
                ->render(),
            'Disabled control must send nothing.',
        );
    }

    #[DataProviderExternal(ControlProvider::class, 'types')]
    public function testKindOfValueSuggestsTheControl(InputType $type, mixed $value, string $expected): void
    {
        $data = new FieldData(
            'Sample[a]',
            'Label',
            type: $type,
            options: $type === InputType::SELECT ? ['news' => 'News', 'offers' => 'Offers'] : [],
            value: $value,
        );

        self::assertSame(
            $expected,
            Field::tag()
                ->field($data)
                ->render(),
            'Control must edit the value.',
        );
    }

    public function testPasswordIsNeverGivenBack(): void
    {
        self::assertStringNotContainsString(
            's3cret',
            Field::tag()
                ->field(
                    new FieldData(
                        'password',
                        'Password',
                        value: 's3cret',
                    ),
                )
                ->control(InputPassword::class)
                ->render(),
            'Markup must not have the password.',
        );
    }

    public function testRadioButtonsOfTheSamePathHaveTheirOwnIdentifier(): void
    {
        $field = Field::tag()->field(
            new FieldData(
                'Order[pay]',
                'Payment',
                required: true,
                value: 'cash',
            ),
        );

        self::assertSame(
            <<<HTML
            <div>
            <input id="order-pay-credit-card" name="Order[pay]" type="radio" value="credit card" required>
            <label for="order-pay-credit-card">Card</label>
            </div>
            <div>
            <input id="order-pay-cash" name="Order[pay]" type="radio" value="cash" checked required>
            <label for="order-pay-cash">Cash</label>
            </div>
            HTML,
            $field
                ->control(InputRadio::tag()->value('credit card'))
                ->label('Card')
            . "\n"
            . $field
                ->control(InputRadio::tag()->value('cash'))
                ->label('Cash'),
            'Value must make the identifier unique.',
        );
    }

    public function testRadioListShowsOneChoice(): void
    {
        self::assertSame(
            <<<HTML
            <fieldset role="radiogroup">
            <legend>
            Topic
            </legend>
            <div id="topic">
            <input id="topic-0" name="topic" type="radio" value="news" checked>
            <label for="topic-0">News</label>
            <input id="topic-1" name="topic" type="radio" value="offers">
            <label for="topic-1">Offers</label>
            </div>
            </fieldset>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'topic',
                        'Topic',
                        options: [
                            'news' => 'News',
                            'offers' => 'Offers',
                        ],
                        value: 'news',
                    ),
                )
                ->control(RadioList::class)
                ->render(),
            'Radio buttons need no hidden input.',
        );
    }

    public function testRangeLimitsTheUnitOfTheValue(): void
    {
        $limits = [
            new Range(18, 120),
        ];

        $age = new FieldData(
            'age',
            type: InputType::NUMBER,
            constraints: $limits,
        );

        self::assertSame(
            <<<HTML
            <div>
            <input id="age" name="age" type="number" max="120" min="18">
            </div>
            HTML,
            Field::tag()
                ->field($age)
                ->render(),
            'Number must have a minimum and a maximum.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="age" name="age" type="range" max="120" min="18">
            </div>
            HTML,
            Field::tag()
                ->field($age)
                ->control(InputRange::class)
                ->render(),
            'Slider must have a minimum and a maximum.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="age" name="age" type="text">
            </div>
            HTML,
            Field::tag()
                ->field($age)
                ->control(InputText::class)
                ->render(),
            'Range of a number must not limit the characters.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="code" name="code" type="number" step="any">
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'code',
                        constraints: $limits,
                    ),
                )
                ->control(InputNumber::class)->render(),
            'Range of a text must not limit a number.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="name" name="name" type="text" maxlength="40">
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'name',
                        constraints: [new Range(max: 40)],
                    ),
                )
                ->render(),
            'Side without a limit must be omitted.',
        );
    }

    public function testReadyControlKeepsItsOptions(): void
    {
        $data = new FieldData(
            'topic',
            'Topic',
            placeholder: 'Choose',
            type: InputType::SELECT,
            options: ['news' => 'News'],
            value: 'offers',
        );

        self::assertSame(
            <<<HTML
            <div>
            <label for="topic">Topic</label>
            <select id="topic" name="topic" size="3">
            <option value="offers" selected>
            Our offers
            </option>
            </select>
            </div>
            HTML,
            Field::tag()
                ->field($data)
                ->control(
                    Select::tag()
                        ->size(3)
                        ->option(
                            Option::tag()
                                ->content('Our offers')
                                ->value('offers'),
                        ),
                )
                ->render(),
            'Options of the data must not be added.',
        );
        self::assertSame(
            <<<HTML
            <fieldset role="radiogroup">
            <legend>
            Topic
            </legend>
            <div id="topic">
            <input id="topic-0" name="topic" type="radio" value="offers" checked>
            <label for="topic-0">Our offers</label>
            </div>
            </fieldset>
            HTML,
            Field::tag()
                ->field($data)
                ->control(
                    RadioList::tag()
                        ->items(
                            ChoiceItem::tag()
                                ->label('Our offers')
                                ->value('offers'),
                        ),
                )
                ->render(),
            'Items of the data must not be added.',
        );
    }

    public function testSelectShowsSeveralChoices(): void
    {
        $data = new FieldData(
            'topics',
            'Topics',
            type: InputType::SELECT,
            required: true,
            multiple: true,
            options: ['news' => 'News', 'offers' => 'Offers'],
            value: ['offers'],
        );

        $expected = <<<HTML
            <div>
            <label for="topics">Topics</label>
            <input name="topics" type="hidden" value="">
            <select id="topics" name="topics[]" multiple required>
            <option value="news">
            News
            </option>
            <option value="offers" selected>
            Offers
            </option>
            </select>
            </div>
            HTML;

        self::assertSame(
            $expected,
            Field::tag()->field($data)->control(Select::class)->render(),
            'Name must be a list, and an empty choice must be sent.',
        );
        self::assertSame(
            $expected,
            Field::tag()
                ->field(
                    new FieldData(
                        'topics',
                        'Topics',
                        required: true,
                        value: 'offers',
                    ),
                )
                ->control(
                    Select::tag()
                        ->multiple(true)
                        ->options(
                            Option::tag()
                                ->content('News')
                                ->value('news'),
                            Option::tag()
                                ->content('Offers')
                                ->value('offers'),
                        ),
                )
                ->render(),
            'Control of the caller can take several values too.',
        );
    }

    #[TestWith([null, ''])]
    #[TestWith(['', ' selected'])]
    #[TestWith(['x', ''])]
    #[TestWith([['news'], ''])]
    public function testSelectStartsWithTheEmptyChoice(mixed $value, string $selected): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="topic">Topic</label>
            <select id="topic" name="topic" required>
            <option value=""{$selected}>
            Choose one
            </option>
            <option value="news">
            News
            </option>
            </select>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'topic',
                        'Topic',
                        placeholder: 'Choose one',
                        type: InputType::SELECT,
                        required: true,
                        options: ['news' => 'News'],
                        value: $value,
                    ),
                )
                ->render(),
            'Required select must have a placeholder label option.',
        );
    }

    public function testSelectUsesTheEmptyChoiceOfTheData(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <select id="topic" name="topic">
            <option value="">
            None
            </option>
            <option value="news">
            News
            </option>
            </select>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'topic',
                        placeholder: 'Choose one',
                        type: InputType::SELECT,
                        options: ['news' => 'News', '' => 'None'],
                    ),
                )
                ->render(),
            'Empty choice must appear once, and first.',
        );
    }

    /**
     * @param class-string<BaseTag&FormControlInterface>|null $control
     */
    #[DataProviderExternal(ControlProvider::class, 'steps')]
    public function testStepAcceptsEveryValueOfTheType(
        InputType $type,
        string|null $step,
        string|null $control,
        string $expected,
    ): void {
        $field = Field::tag()->field(
            new FieldData(
                'a',
                type: $type,
                step: $step,
            ),
        );

        self::assertMatchesRegularExpression(
            "/^<div>\n<input id=\"a\" name=\"a\" type=\"[a-z-]+\"{$expected}>\n<\/div>$/",
            ($control === null ? $field : $field->control($control))->render(),
            'Control must have a step only where the default of HTML rejects a value.',
        );
    }

    public function testTextAreaKeepsTheTextAsItIs(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="4">

            first

                indented &lt;b&gt;


            last</textarea>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'notes',
                        'Notes',
                        value: "\nfirst\n\n    indented <b>\n\n\nlast",
                    ),
                )
                ->control(
                    TextArea::tag()
                        ->rows(4)
                        ->content('Old text'),
                )
                ->render(),
            'Blank lines must be kept, and the text of the control replaced.',
        );
    }

    public function testThrowInvalidArgumentExceptionForAValueWithoutText(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            HelperMessage::VALUE_SHOULD_BE_ARRAY_SCALAR_NULL_ENUM->getMessage(stdClass::class),
        );

        Field::tag()
            ->field(
                new FieldData(
                    'name',
                    value: new stdClass(),
                ),
            )
            ->render();
    }

    #[TestWith(['Order[address]', InputType::GROUP, false])]
    #[TestWith(['Order[flags]', InputType::CHECKBOX, true])]
    #[TestWith(['Order[items]', InputType::GROUP, true])]
    #[TestWith(['Order[tags]', InputType::TEXT, true])]
    public function testThrowLogicExceptionForDataWithoutASingleControl(
        string $name,
        InputType $type,
        bool $multiple,
    ): void {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::ONE_CONTROL_IS_NOT_ENOUGH->getMessage($name),
        );

        Field::tag()
            ->field(
                new FieldData(
                    $name,
                    type: $type,
                    multiple: $multiple,
                ),
            )
            ->render();
    }

    /**
     * @param class-string<BaseTag&FormControlInterface> $control
     */
    #[DataProviderExternal(ControlProvider::class, 'controlsOfOneValue')]
    public function testThrowLogicExceptionWhenTheControlCannotShowAList(string $control): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::ONE_CONTROL_IS_NOT_ENOUGH->getMessage('tags'),
        );

        Field::tag()
            ->field(
                new FieldData(
                    'tags',
                    multiple: true,
                    value: ['a'],
                ),
            )
            ->control($control)
            ->render();
    }

    public function testValueOfAFileIsNotRead(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <input id="photo" name="photo" type="file">
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'photo',
                        value: new stdClass(),
                    ),
                )
                ->control(InputFile::class)
                ->render(),
            'Uploaded file must not reach the markup.',
        );
    }

    public function testValueOfTheDataReplacesTheOneOfTheControl(): void
    {
        $field = Field::tag()->control(InputText::tag()->value('Default'));

        self::assertSame(
            <<<HTML
            <div>
            <input id="name" name="name" type="text" value="Ada">
            </div>
            HTML,
            $field
                ->field(
                    new FieldData(
                        'name',
                        value: 'Ada',
                    ),
                )
                ->render(),
            'Text that a person typed must be kept.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="name" name="name" type="text">
            </div>
            HTML,
            $field
                ->field(new FieldData('name'))
                ->render(),
            'Data without a value must leave the control empty.',
        );
    }

    #[DataProviderExternal(ControlProvider::class, 'values')]
    public function testValueRendersAsText(mixed $value, string $attribute): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <input id="a" name="a" type="text"{$attribute}>
            </div>
            HTML,
            Field::tag()
                ->field(
                    new FieldData(
                        'a',
                        value: $value,
                    ),
                )
                ->render(),
            'Attribute must have the text of the value.',
        );
    }

    #[TestWith([null, 0])]
    #[TestWith(['', 0])]
    #[TestWith(['news', 1])]
    #[TestWith([['news', 'offers', 'x', ['y']], 2])]
    public function testValuesOfAListCanBeAnything(mixed $value, int $checked): void
    {
        $data = new FieldData(
            'topics',
            multiple: true,
            options: ['news' => 'News', 'offers' => 'Offers', '' => 'None'],
            value: $value,
        );

        self::assertSame(
            $checked,
            substr_count(
                Field::tag()
                    ->field($data)
                    ->control(CheckboxList::class)
                    ->render(),
                ' checked',
            ),
            'Only the options of the value must be checked.',
        );
        self::assertSame(
            $checked,
            substr_count(
                Field::tag()
                    ->field($data)
                    ->control(Select::class)
                    ->render(),
                ' selected',
            ),
            'Only the options of the value must be selected.',
        );
    }
}
