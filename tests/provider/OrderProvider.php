<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\provider;

use Closure;
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\field\tests\support\CallerPart;
use uiawesome\html\form\{InputEmail, RadioList};
use uiawesome\model\form\Field as FieldData;
use uiawesome\theme\{Recipe, Theme};

/**
 * Data provider for {@see \uiawesome\html\field\tests\OrderTest} test cases.
 *
 * Provides realistic configurations of a field, as lists of setters, and their markup.
 */
final class OrderProvider
{
    /**
     * @phpstan-return array<string, array{list<Closure(Field): Field>, string}>
     */
    public static function fields(): array
    {
        $theme = Theme::compose(
            ThemeProvider::theme(),
            Theme::of(
                CallerPart::class,
                static fn(CallerPart $part): Recipe => new Recipe(
                    Field::class,
                    ['autocomplete' => 'off', 'class' => 'variant', 'title' => 'Theme'],
                    static fn(Field $field): Field => $field
                        ->label('Theme')
                        ->part(FieldPart::WRAPPER, ['class' => 'recipe', 'title' => 'Recipe'])
                        ->template("{control}\n{label}\n{hint}\n{error}"),
                ),
            ),
        );

        return [
            'control with a theme and a variant' => [
                [
                    static fn(Field $field): Field => $field->theme($theme, CallerPart::FLOATING),
                    static fn(Field $field): Field => $field->field(
                        new FieldData(
                            'email',
                            'Email',
                            'We send the receipt here.',
                            value: 'ada@example',
                            errors: ['Not complete.'],
                        ),
                    ),
                    static fn(Field $field): Field => $field->control(InputEmail::tag()->autocomplete('email')),
                    static fn(Field $field): Field => $field->label('Your email'),
                    static fn(Field $field): Field => $field->id('contact'),
                    static fn(Field $field): Field => $field->attributes(['class' => 'own', 'title' => 'Own']),
                    static fn(Field $field): Field => $field->part(FieldPart::WRAPPER, ['class' => 'own', 'title' => 'Own']),
                    static fn(Field $field): Field => $field->suffix('@'),
                ],
                <<<HTML
                <div class="wrapper recipe own" title="Own">
                <div class="input_group">
                <input class="control invalid variant own" id="contact" name="email" type="email" value="ada@example" title="Own" autocomplete="email" aria-describedby="contact-help contact-error" aria-invalid="true">
                <span class="suffix">@</span>
                </div>
                <label class="label" for="contact">Your email</label>
                <div class="hint" id="contact-help">
                We send the receipt here.
                </div>
                <div class="error" id="contact-error">
                Not complete.
                </div>
                </div>
                HTML,
            ],
            'list with a hint and a template' => [
                [
                    static fn(Field $field): Field => $field->theme($theme),
                    static fn(Field $field): Field => $field->field(
                        new FieldData('plan', 'Plan', value: 'team', options: ['free' => 'Free', 'team' => 'Team']),
                    ),
                    static fn(Field $field): Field => $field->control(RadioList::class),
                    static fn(Field $field): Field => $field->hint('You can change it later.'),
                    static fn(Field $field): Field => $field->id('own'),
                    static fn(Field $field): Field => $field->enclosedByLabel(),
                    static fn(Field $field): Field => $field->part(FieldPart::CONTROL_RADIO, 'own'),
                    static fn(Field $field): Field => $field->template("{label}\n{hint}\n{control}"),
                ],
                <<<HTML
                <fieldset class="wrapper" role="radiogroup" aria-describedby="own-help">
                <legend class="legend">
                Plan
                </legend>
                <div class="hint" id="own-help">
                You can change it later.
                </div>
                <div id="own">
                <div class="choice">
                <label class="choice_label" for="own-0"><input class="control_radio own" id="own-0" name="plan" type="radio" value="free">Free</label>
                </div>
                <div class="choice">
                <label class="choice_label" for="own-1"><input class="control_radio own" id="own-1" name="plan" type="radio" value="team" checked>Team</label>
                </div>
                </div>
                </fieldset>
                HTML,
            ],
        ];
    }
}
