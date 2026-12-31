<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests;

use LogicException;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use uiawesome\html\field\exception\Message;
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\field\tests\provider\FieldProvider;
use uiawesome\html\form\{InputCheckbox, InputText, RadioList};
use uiawesome\html\phrasing\Em;
use uiawesome\model\form\{Field as FieldData, InputType};

/**
 * Unit tests for the texts, the identifiers and the attributes of {@see Field}.
 *
 * {@see FieldProvider} for test case data providers.
 */
final class FieldTest extends TestCase
{
    public function testAttributesOfTheCallerReplaceThoseOfTheData(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="user-name">Name</label>
            <input class="control own" id="user-name" name="User[name]" type="text" placeholder="Theirs" data-mask="a">
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('User[name]', 'Name', placeholder: 'Ours', required: true))
                ->control(InputText::tag()->class('control')->placeholder('Theirs'))
                ->attributes(['class' => 'own', 'required' => false])
                ->dataAttributes(['mask' => 'a'])
                ->render(),
            'Attributes of the control and of the field must win, and their classes must accumulate.',
        );
    }

    public function testDescriptionKeepsTheOneOfTheCaller(): void
    {
        $field = Field::tag()->field(new FieldData('name', 'Name', 'Help.', errors: ['Wrong.']));

        $expected = <<<HTML
            <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text" aria-describedby="rules name-help name-error" aria-invalid="true">
            <div id="name-help">
            Help.
            </div>
            <div id="name-error">
            Wrong.
            </div>
            </div>
            HTML;

        self::assertSame(
            $expected,
            $field->attributes(['aria-describedby' => 'rules'])->render(),
            'Description of the field must come first.',
        );
        self::assertSame(
            $expected,
            $field->attributes(['aria' => ['describedby' => 'rules']])->render(),
            'Grouped names must have the same effect.',
        );
        self::assertSame(
            $expected,
            $field->control(InputText::tag()->addAttribute('aria-describedby', 'rules'))->render(),
            'Description of the control must be kept.',
        );
    }

    public function testDescriptionUsesTheIdentifierOfThePart(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text" aria-describedby="rules" aria-invalid="true">
            <div id="rules">
            Help.
            </div>
            <div>
            Wrong.
            </div>
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('name', 'Name', 'Help.', errors: ['Wrong.']))
                ->part(FieldPart::HINT, ['id' => 'rules'])
                ->part(FieldPart::ERROR, ['id' => null])
                ->render(),
            'Description must name only identifiers that exist.',
        );
    }

    public function testEmptyHintLeavesNoDescription(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text">
            </div>
            HTML,
            Field::tag()->field(new FieldData('name', 'Name', 'Help.'))->hint('')->render(),
            'Element and reference must be omitted.',
        );
    }

    public function testEmptyLabelNamesTheControlWithAnAttribute(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <input id="q" name="q" type="text" aria-label="Search &amp; find">
            </div>
            HTML,
            Field::tag()->field(new FieldData('q', 'Search & find'))->label('')->render(),
            'Control must keep an accessible name.',
        );
        self::assertSame(
            <<<HTML
            <fieldset role="radiogroup" aria-label="Color">
            <div id="color">
            <input id="color-0" name="color" type="radio" value="r">
            <label for="color-0">Red</label>
            </div>
            </fieldset>
            HTML,
            Field::tag()
                ->field(new FieldData('color', 'Color', options: ['r' => 'Red']))
                ->control(RadioList::class)
                ->label('')
                ->render(),
            'Group must keep an accessible name.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="q" name="q" type="text">
            </div>
            HTML,
            Field::tag()->field(new FieldData('q'))->render(),
            'Data without a label has no name to give.',
        );
    }

    public function testErrorsAreEncodedAndEachOneHasALine(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text" aria-describedby="name-error" aria-invalid="true">
            <div id="name-error">
            Use &lt;b&gt;.<br>
            Too short.
            </div>
            </div>
            HTML,
            Field::tag()->field(new FieldData('name', 'Name', errors: ['Use <b>.', 'Too short.']))->render(),
            'Every error must be shown.',
        );
    }

    public function testIdentifierOfTheCallerSeparatesTwoFieldsOfTheSamePath(): void
    {
        $field = Field::tag()->field(new FieldData('User[name]', 'Name', 'Help.'));

        self::assertSame(
            <<<HTML
            <div>
            <label for="user-name">Name</label>
            <input id="user-name" name="User[name]" type="text" aria-describedby="user-name-help">
            <div id="user-name-help">
            Help.
            </div>
            </div>
            <div>
            <label for="again">Name</label>
            <input id="again" name="User[name]" type="text" aria-describedby="again-help">
            <div id="again-help">
            Help.
            </div>
            </div>
            HTML,
            "{$field}\n{$field->id('again')}",
            'Every identifier must follow the one of the control.',
        );
    }

    public function testLabelContainsTheControl(): void
    {
        $data = new FieldData('name', 'Name');

        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name<input id="name" name="name" type="text"></label>
            </div>
            HTML,
            Field::tag()->field($data)->enclosedByLabel()->render(),
            'Text must come before the control.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <span>$</span>
            <label for="name">Name<input id="name" name="name" type="text"></label>
            </div>
            HTML,
            Field::tag()->field($data)->enclosedByLabel()->prefix('$')->render(),
            'Prefix must stay outside the label.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="name" name="name" type="text" aria-label="Name">
            </div>
            HTML,
            Field::tag()->field($data)->enclosedByLabel()->label('')->render(),
            'There is no label without a text.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text">
            </div>
            HTML,
            Field::tag()->field($data)->enclosedByLabel()->enclosedByLabel(false)->render(),
            'Last call must win.',
        );
    }

    public function testLabelOfACheckboxContainsIt(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="terms">
            <input name="terms" type="hidden" value="0">
            <input id="terms" name="terms" type="checkbox" value="1">
            I accept
            </label>
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('terms', 'I accept', type: InputType::CHECKBOX))
                ->enclosedByLabel()
                ->render(),
            'Control must come before the text.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input name="terms" type="hidden" value="0">
            <input id="terms" name="terms" type="checkbox" value="1" aria-label="I accept">
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('terms', 'I accept', type: InputType::CHECKBOX))
                ->label('')
                ->render(),
            'Control must keep an accessible name.',
        );
    }

    public function testLabelOfEachChoiceContainsIt(): void
    {
        self::assertSame(
            <<<HTML
            <fieldset role="radiogroup">
            <legend>
            Color
            </legend>
            <div id="color">
            <label for="color-0"><input id="color-0" name="color" type="radio" value="r">Red</label>
            </div>
            </fieldset>
            HTML,
            Field::tag()
                ->field(new FieldData('color', 'Color', options: ['r' => 'Red']))
                ->control(RadioList::class)
                ->enclosedByLabel()
                ->render(),
            'Legend must stay outside the choices.',
        );
    }

    public function testLabelWithMarkupReachesTheLegendAsItIs(): void
    {
        self::assertStringContainsString(
            "<legend>\n<em>Color &amp; size</em>\n</legend>",
            Field::tag()
                ->field(new FieldData('color', 'Color', options: ['r' => 'Red']))
                ->control(RadioList::class)
                ->label(Em::tag()->content('Color & size'))
                ->render(),
            'Markup must be encoded once.',
        );
    }

    public function testNameOfTheCallerReachesEveryInput(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <input name="agree" type="hidden" value="0">
            <input id="agree" name="agree" type="checkbox" value="1">
            <label for="agree">Terms</label>
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('terms', 'Terms', type: InputType::CHECKBOX))
                ->control(InputCheckbox::tag()->name('agree'))
                ->render(),
            'Hidden input must have the name of the control.',
        );
    }

    public function testPrefixAndSuffixAreBesideTheControl(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="price">Price</label>
            <span>&lt;\$&gt;</span>
            <input id="price" name="price" type="text">
            <em>USD</em>
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('price', 'Price'))
                ->prefix('<$>')
                ->suffix(Em::tag()->content('USD'))
                ->render(),
            'Text must be encoded, and markup must have no other element.',
        );
    }

    /**
     * @param callable(Field): Field $set
     */
    #[DataProviderExternal(FieldProvider::class, 'setters')]
    public function testSetterReturnsAnotherField(callable $set): void
    {
        $field = Field::tag()->field(new FieldData('name', 'Name', 'Help.'));

        $before = $field->render();
        $changed = $set($field);

        self::assertNotSame($field, $changed, 'Setter must return another field.');
        self::assertNotSame($before, $changed->render(), 'Setter must have an effect.');
        self::assertSame($before, $field->render(), 'Original field must not change.');
    }

    public function testTemplateOrdersTheElements(): void
    {
        $field = Field::tag()->field(new FieldData('name', 'Name', 'Help.', errors: ['Wrong.']));

        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name</label>
            <div id="name-help">
            Help.
            </div>
            <div id="name-error">
            Wrong.
            </div>
            <input id="name" name="name" type="text" aria-describedby="name-help name-error" aria-invalid="true">
            </div>
            HTML,
            $field->template("{label}\n{hint}\n{error}\n{control}")->render(),
            'Template must set the order.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input id="name" name="name" type="text" aria-invalid="true" aria-label="Name">
            </div>
            HTML,
            $field->template('{control}')->render(),
            'Elements that the template omits must not be described, and the control keeps a name.',
        );
    }

    public function testTemplateWithoutLabelKeepsTheNameOfTheControl(): void
    {
        $text = Field::tag()->field(new FieldData('name', 'Name'))->template('{control}');
        $list = new FieldData(
            'topics',
            'Topics',
            type: InputType::SELECT,
            multiple: true,
            options: ['news' => 'News'],
        );

        self::assertSame(
            <<<HTML
            <div>
            <label for="name">Name<input id="name" name="name" type="text"></label>
            </div>
            HTML,
            $text->enclosedByLabel()->render(),
            'Label around the control must name it.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <input name="gift" type="hidden" value="0">
            <input id="gift" name="gift" type="checkbox" value="1">
            <label for="gift">Gift</label>
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('gift', 'Gift', type: InputType::CHECKBOX))
                ->template('{control}')
                ->render(),
            'Label beside a checkbox must name it.',
        );
        self::assertStringStartsWith(
            '<fieldset aria-label="Topics">',
            Field::tag()->field($list)->enclosedByLabel()->template('{control}')->render(),
            'List without its legend must keep a name.',
        );
    }

    public function testTextOfAPersonIsNotATemplate(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <label for="name">{hint}</label>
            <input id="name" name="name" type="text" value='{error}' aria-describedby="name-help">
            <div id="name-help">
            {control}
            </div>
            </div>
            HTML,
            Field::tag()->field(new FieldData('name', '{hint}', '{control}', value: '{error}'))->render(),
            'Tokens in a value must stay as text.',
        );
    }

    public function testTextsOfTheCallerReplaceThoseOfTheData(): void
    {
        $field = Field::tag()->field(new FieldData('name', 'Name', 'Help.'));

        self::assertSame(
            <<<HTML
            <div>
            <label for="name">&lt;b&gt;</label>
            <input id="name" name="name" type="text" aria-describedby="name-help">
            <div id="name-help">
            R&amp;D
            </div>
            </div>
            HTML,
            $field->label('<b>')->hint('R&D')->render(),
            'Text must be encoded.',
        );
        self::assertSame(
            <<<HTML
            <div>
            <label for="name"><em>Name</em></label>
            <input id="name" name="name" type="text" aria-describedby="name-help">
            <div id="name-help">
            <em>Help</em>
            </div>
            </div>
            HTML,
            $field->label(Em::tag()->content('Name'))->hint(Em::tag()->content('Help'))->render(),
            'Markup must not be encoded.',
        );
    }

    public function testThrowLogicExceptionWhenThereIsNoData(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(Message::DATA_NOT_SET->getMessage());

        Field::tag()->render();
    }
}
