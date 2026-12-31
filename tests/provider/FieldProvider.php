<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\provider;

use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\field\tests\FieldTest;
use uiawesome\html\form\InputEmail;
use uiawesome\model\form\Field as FieldData;
use uiawesome\theme\Theme;

/**
 * Data provider for {@see FieldTest} test cases.
 *
 * Provides one call of each setter of {@see Field}.
 */
final class FieldProvider
{
    /**
     * @return iterable<string, array{callable(Field): Field}>
     */
    public static function setters(): iterable
    {
        yield 'control' => [static fn(Field $field): Field => $field->control(InputEmail::class)];
        yield 'enclosedByLabel' => [static fn(Field $field): Field => $field->enclosedByLabel()];
        yield 'field' => [static fn(Field $field): Field => $field->field(new FieldData('other'))];
        yield 'hint' => [static fn(Field $field): Field => $field->hint('Other')];
        yield 'label' => [static fn(Field $field): Field => $field->label('Other')];
        yield 'part' => [static fn(Field $field): Field => $field->part(FieldPart::WRAPPER, 'other')];
        yield 'prefix' => [static fn(Field $field): Field => $field->prefix('Other')];
        yield 'suffix' => [static fn(Field $field): Field => $field->suffix('Other')];
        yield 'template' => [static fn(Field $field): Field => $field->template('{control}')];
        yield 'theme' => [
            static fn(Field $field): Field => $field->theme(
                Theme::of(FieldPart::class, static fn(FieldPart $part): string => $part->name),
            ),
        ];
    }
}
