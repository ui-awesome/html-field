<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests;

use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\field\tests\provider\ThemeProvider;
use uiawesome\html\field\tests\support\CallerPart;
use uiawesome\html\form\{CheckboxList, ChoiceItem, InputText, RadioList};
use uiawesome\html\phrasing\Em;
use uiawesome\model\form\{Field as FieldData, InputType};
use uiawesome\theme\{Recipe, Theme};
use UnitEnum;

/**
 * Unit tests for the theme of {@see Field} and for the attributes that a caller sets on its parts.
 *
 * {@see ThemeProvider} for test case data providers.
 */
final class ThemeTest extends TestCase
{
    public function testAttributesOfAReadyListWinOverTheTheme(): void
    {
        $theme = Theme::of(
            FieldPart::class,
            static fn(FieldPart $part): array => ['class' => 'theirs', 'title' => 'Theirs'],
        );
        $list = RadioList::tag()
            ->itemAttributes(['class' => 'own', 'title' => 'Ours'])
            ->itemContainerAttributes(['class' => 'own', 'title' => 'Ours'])
            ->itemLabelAttributes(['class' => 'own', 'title' => 'Ours'])
            ->items(ChoiceItem::tag()->label('News')->value('news'));

        self::assertStringContainsString(
            <<<HTML
            <div class="own theirs" title="Ours">
            <input class="own theirs" id="topic-0" name="topic" type="radio" value="news" title="Ours">
            <label class="own theirs" for="topic-0" title="Ours">News</label>
            </div>
            HTML,
            Field::tag()->theme($theme)->field(new FieldData('topic'))->control($list)->render(),
            'Classes must accumulate, and any other attribute must be the one of the caller.',
        );
    }

    public function testAttributesOfTheCallerWinOverTheTheme(): void
    {
        $theme = Theme::of(
            FieldPart::class,
            static fn(FieldPart $part): array => ['class' => 'theirs', 'lang' => 'en', 'title' => 'Theirs'],
        );
        $field = Field::tag()->field(new FieldData('name', 'Name'));

        $expected = <<<HTML
            <div title="Ours">
            <label class="theirs own more" for="name" title="Ours">Name</label>
            <input class="theirs own" id="name" name="name" type="text" title="Ours" lang="en">
            </div>
            HTML;
        $set = static fn(Field $field): Field => $field
            ->part(FieldPart::WRAPPER, ['class' => null, 'lang' => null, 'title' => 'Ours'])
            ->part(FieldPart::LABEL, ['class' => ['own'], 'lang' => null])
            ->part(FieldPart::LABEL, 'more')
            ->part(FieldPart::LABEL, ['title' => 'Ours'])
            ->attributes(['class' => 'own', 'title' => 'Ours']);

        self::assertSame(
            $expected,
            $set($field->theme($theme))->render(),
            "Classes must accumulate, and 'null' must remove an attribute.",
        );
        self::assertSame(
            $expected,
            $set($field)->theme($theme)->render(),
            'Order of the calls must not matter.',
        );
    }

    public function testClassesOfThePartsAccumulateWithoutATheme(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            <div class="switch">
            <input name="gift" type="hidden" value="0">
            <input class="big wrong" id="gift" name="gift" type="checkbox" value="1" aria-describedby="gift-error" aria-invalid="true">
            <label for="gift">Gift</label>
            </div>
            <div id="gift-error">
            Wrong.
            </div>
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('gift', 'Gift', type: InputType::CHECKBOX, errors: ['Wrong.']))
                ->part(FieldPart::CHOICE, 'switch')
                ->part(FieldPart::CONTROL_CHECKBOX, 'big')
                ->part(FieldPart::INVALID, 'wrong')
                ->render(),
            'Parts must work without a theme.',
        );
    }

    /**
     * @param list<string>|string|Stringable|UnitEnum $class
     */
    #[DataProviderExternal(ThemeProvider::class, 'classes')]
    public function testClassOfAnyKindJoinsTheOthers(array|string|Stringable|UnitEnum $class): void
    {
        self::assertSame(
            <<<HTML
            <div class="first news">
            <input id="a" name="a" type="text">
            </div>
            HTML,
            Field::tag()
                ->field(new FieldData('a'))
                ->part(FieldPart::WRAPPER, 'first')
                ->part(FieldPart::WRAPPER, ['class' => $class])
                ->render(),
            'Second call must not replace the class of the first one.',
        );
    }

    #[DataProviderExternal(ThemeProvider::class, 'fields')]
    public function testEveryPartAsksTheTheme(Field $field, string $expected): void
    {
        self::assertSame(
            $expected,
            $field->theme(ThemeProvider::theme())->render(),
            'Every element must have the answer for its part.',
        );
    }

    public function testFieldWithAThemeServesEveryFormField(): void
    {
        $field = Field::tag()->theme(ThemeProvider::theme());

        $first = $field->field(new FieldData('a', 'A'))->part(FieldPart::WRAPPER, 'col')->label('Other')->render();

        self::assertStringContainsString('class="wrapper col"', $first, 'Class of the caller must be added.');
        self::assertSame(
            <<<HTML
            <div class="wrapper">
            <label class="label" for="b">B</label>
            <input class="control" id="b" name="b" type="text">
            </div>
            HTML,
            $field->field(new FieldData('b', 'B'))->render(),
            'Nothing of the first field may reach the second one.',
        );
    }

    public function testMarkupBesideTheControlHasNoElementOfItsOwn(): void
    {
        self::assertSame(
            <<<HTML
            <div class="wrapper">
            <div class="input_group">
            <input class="control" id="a" name="a" type="text">
            <em>kg</em>
            </div>
            </div>
            HTML,
            Field::tag()
                ->theme(ThemeProvider::theme())
                ->field(new FieldData('a'))
                ->suffix(Em::tag()->content('kg'))
                ->render(),
            'Markup must be rendered as it is.',
        );
    }

    public function testPartWithoutAnAnswerHasNoAttributes(): void
    {
        $theme = Theme::of(
            FieldPart::class,
            static fn(FieldPart $part): string|null => $part === FieldPart::CONTROL ? 'input' : null,
        );

        self::assertSame(
            <<<HTML
            <div>
            <label for="a">A</label>
            <input class="input" id="a" name="a" type="text">
            <span>kg</span>
            </div>
            HTML,
            Field::tag()->theme($theme)->field(new FieldData('a', 'A'))->suffix('kg')->render(),
            'Elements that exist only for their look must be omitted.',
        );
    }

    public function testRecipeOfAnApplicationConfiguresTheField(): void
    {
        $theme = Theme::compose(
            ThemeProvider::theme(),
            Theme::of(
                CallerPart::class,
                static fn(CallerPart $part): Recipe => new Recipe(
                    Field::class,
                    ['autocomplete' => 'off'],
                    static fn(Field $field): Field => $field
                        ->part(FieldPart::WRAPPER, 'form-floating')
                        ->template("{control}\n{label}\n{error}"),
                ),
            ),
        );

        self::assertSame(
            <<<HTML
            <div class="wrapper form-floating">
            <input class="control" id="a" name="a" type="text" autocomplete="off">
            <label class="label" for="a">A</label>
            </div>
            HTML,
            Field::tag()->theme($theme, CallerPart::FLOATING)->field(new FieldData('a', 'A'))->render(),
            'Part of the application must configure the field, and its own parts must be asked too.',
        );
    }

    public function testRecipeOfAPartGivesItsAttributes(): void
    {
        $theme = Theme::of(
            FieldPart::class,
            static fn(FieldPart $part): Recipe => new Recipe(
                InputText::class,
                'input',
                static fn(InputText $input): InputText => $input->title('Never'),
            ),
        );

        self::assertSame(
            <<<HTML
            <div class="input">
            <input class="input" id="a" name="a" type="text">
            </div>
            HTML,
            Field::tag()->theme($theme)->field(new FieldData('a'))->render(),
            'Parts are elements, so a recipe must add only attributes.',
        );
    }

    public function testStateIsTheOneOfTheForm(): void
    {
        $field = Field::tag()->theme(ThemeProvider::theme());

        self::assertStringContainsString(
            'class="control valid"',
            $field->field(new FieldData('a', valid: true))->render(),
            'Submitted value must be valid.',
        );
        self::assertStringContainsString(
            'class="control invalid"',
            $field->field(new FieldData('a', errors: ['Wrong.'], valid: true))->render(),
            'Errors must win.',
        );
        self::assertStringContainsString(
            'class="control"',
            $field->field(new FieldData('a'))->render(),
            'Form without input has no state.',
        );
    }

    public function testThemeCannotBreakTheWiringOfTheField(): void
    {
        $theme = Theme::of(
            FieldPart::class,
            static fn(FieldPart $part): array => ['id' => 'x', 'for' => 'x', 'name' => 'x', 'role' => 'x'],
        );

        self::assertStringContainsString(
            '<label id="x" name="x" for="a" role="x">A</label>' . "\n" . '<input id="a" name="a" type="text"',
            Field::tag()->theme($theme)->field(new FieldData('a', 'A'))->render(),
            'Structural attributes must win over the theme.',
        );
        self::assertStringContainsString(
            '<fieldset id="x" name="x" for="x" role="radiogroup">',
            Field::tag()->theme($theme)->field(new FieldData('a', 'A'))->control(RadioList::class)->render(),
            'Role of the group must win over the theme.',
        );
    }

    public function testThemeOfAnotherPackageHasNoEffect(): void
    {
        $field = Field::tag()->field(new FieldData('a', 'A'))->control(CheckboxList::class);

        self::assertSame(
            $field->render(),
            $field->theme(Theme::of(CallerPart::class, static fn(CallerPart $part): string => 'x'))->render(),
            'Theme without answers for the field must leave it unchanged.',
        );
    }
}
