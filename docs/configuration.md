# Configuration reference

## Overview

`Field` renders one form field. It needs the data of the field, and it can have a theme, another control and attributes
of the caller. A field does not change: every setter returns another one, so an application keeps one field with its
theme and gives it the data of each form field. Requests can share it.

```php
$field = Field::tag()->theme($theme);

echo $field->field($form->field('email'));
echo $field->field($form->field('address.city'));
```

## Setters

| Setter                                            | Effect                                                                          |
| ------------------------------------------------- | ------------------------------------------------------------------------------- |
| `field($data)`                                    | Sets the data: name, value, texts and errors                                    |
| `control(InputEmail::class)`                      | Creates that control, with the options of the data                              |
| `control(Select::tag()->option(...))`             | Uses a ready control, with its own options                                      |
| `label($content)`, `hint($content)`               | Replaces the text of the data; an empty text removes the element                |
| `prefix($content)`, `suffix($content)`            | Puts a text or markup beside the control                                        |
| `enclosedByLabel()`                               | Puts the control inside its label                                               |
| `template("{label}\n{hint}\n{error}\n{control}")` | Orders the elements; an element that the template omits is not rendered         |
| `theme($theme)`                                   | Sets the theme                                                                  |
| `part(FieldPart::LABEL, 'visually-hidden')`       | Sets classes or attributes of one part                                          |
| `attributes([...])`, `class('...')`, `id('...')`  | Sets attributes of the control, as every other setter of global attributes does |

A `string` is text, and it is encoded. An object that renders markup, such as `Em::tag()`, is not. `Markup` of
`ui-awesome/html-core` holds trusted markup.

## Data

The data is a
[`uiawesome\model\form\Field`](https://github.com/ui-awesome/model/blob/main/docs/configuration.md#fields).
`Form::field('address.city')` creates it from a typed class. It is a plain object, so an application with other form
models [creates it from them](examples.md#fields-of-a-yii-model).

### Control

The type of the data suggests the control when the caller does not choose one:

| `InputType`                                         | Control                                             |
| --------------------------------------------------- | --------------------------------------------------- |
| `CHECKBOX`                                          | `InputCheckbox`                                     |
| `DATE`, `DATETIME_LOCAL`, `MONTH`, `NUMBER`, `TIME` | The input with that type                            |
| `FILE`                                              | `InputFile`                                         |
| `GROUP`                                             | None: render each field of the nested object        |
| `PASSWORD`                                          | `InputPassword`                                     |
| `SELECT`                                            | `Select`, or `CheckboxList` when the data is a list |
| `TEXT`                                              | `InputText`                                         |

A list of anything else needs one field for each item, such as `$form->field('items.0.sku')`. A field that cannot show
its data in one control throws `LogicException`.

### Value

The value always comes from the data, so a control never replaces what a person typed.

- A value object is written as the text that the model gives, or as its string form. An object without one throws
  `InvalidArgumentException`.
- A request can send an array for any name. An array for a single value is shown as no value.
- The value of a password and of a file is never written.
- A text area keeps its text as it is, with its blank lines.

### Attributes that the data suggests

| Data          | Attribute                                                                                     |
| ------------- | --------------------------------------------------------------------------------------------- |
| `required`    | `required`, on every control that allows it. Not on a checkbox: see [Checkboxes](#checkboxes) |
| `placeholder` | `placeholder`, or the first option of a select                                                |
| `#[Range]`    | `min` and `max` of a number, or `minlength` and `maxlength` of a text                         |
| `multiple`    | `multiple`, and a name that ends in `[]`                                                      |
| `step`        | `step="any"` for a `float` and `step="1"` for a time with seconds. An `int` needs none        |

A number input for a value whose type is not a number, such as a price in a `string`, has `step="any"`: the type does
not tell whether it has decimals, and a browser rejects them by default. Pass `['step' => 1]` for a whole number.

`autocomplete` and `inputmode` depend on the meaning of a value, which its type does not tell. Set them where you render
the field: `->attributes(['autocomplete' => 'email'])`.

### Checkboxes

A browser sends nothing for a box that is not checked. The field writes a hidden input before the control, so the
request always has the name:

| Control                            | Hidden value | Result without a choice |
| ---------------------------------- | ------------ | ----------------------- |
| Checkbox of a `bool`               | `0`          | `false`                 |
| `CheckboxList`, `Select` of a list | Empty text   | No value                |

The hidden input belongs to the same `form` as the control, and it is disabled with it. A disabled control sends
nothing. The attributes of a list belong to the element around its boxes, so disable the whole group instead:
`->part(FieldPart::WRAPPER, ['disabled' => true])`.

For a checkbox, `required` in HTML means that a person must check it. A `bool` without a default only needs an answer,
and the hidden input gives it, so the field does not add `required`. For terms that a person must accept, add it with
`->attributes(['required' => true])` and check the value in the class.

## Parts

`FieldPart` names the elements of a field. A theme answers for them, and `part()` changes one of them.

| Part               | Element                                                                                       |
| ------------------ | --------------------------------------------------------------------------------------------- |
| `WRAPPER`          | `div` around the field, or `fieldset` around a list of checkboxes or radio buttons            |
| `LABEL`            | `label` of a control                                                                          |
| `LEGEND`           | `legend` of a list                                                                            |
| `CONTROL`          | Control in which a person types: a text, a number, a date or a text area                      |
| `CONTROL_CHECKBOX` | Checkbox, also each one of a list                                                             |
| `CONTROL_COLOR`    | Color picker                                                                                  |
| `CONTROL_FILE`     | File picker                                                                                   |
| `CONTROL_RADIO`    | Radio button, also each one of a list                                                         |
| `CONTROL_RANGE`    | Slider                                                                                        |
| `CONTROL_SELECT`   | Select                                                                                        |
| `RANGE`            | `span` around a slider. Rendered only when it has attributes                                  |
| `INVALID`, `VALID` | State of the control, added to its other part                                                 |
| `CHOICE`           | `div` around a checkbox or a radio button and its label. Rendered only when it has attributes |
| `CHOICE_LABEL`     | `label` of a checkbox or a radio button                                                       |
| `INPUT_GROUP`      | `div` around the control, its prefix and its suffix. Rendered only when it has attributes     |
| `PREFIX`, `SUFFIX` | `span` around a text beside the control. Markup has no element of its own                     |
| `HINT`             | `div` with the hint                                                                           |
| `ERROR`            | `div` with the errors, one on each line                                                       |

`LABEL` belongs to a control that is not a checkbox or a radio button, and `CHOICE_LABEL` to those two.

### Order

The attributes apply in this order, and the last one wins. Classes accumulate.

1. The answer of the theme.
2. The attributes that connect the elements, such as `id`, `for`, `name` and `aria-describedby`. A theme cannot break
   them.
3. The attributes of the caller: those of the control, of `attributes()` and of `part()`. In `part()`, `null` removes
   the attribute of the theme.

The field asks the theme when it renders, so the order of the calls does not matter. This includes a recipe that
configures the whole field: it fills only what the caller did not set on the field or on its control.

### Theme of an application

For Bootstrap 5 and 6, install [`ui-awesome/theme-bootstrap`](https://github.com/ui-awesome/theme-bootstrap), whose
themes answer for every part. A theme of your own is one `match`, and `null` leaves a part without attributes:

```php
<?php

declare(strict_types=1);

use uiawesome\html\field\{Field, FieldPart};
use uiawesome\model\form\Field as FieldData;
use uiawesome\theme\Theme;

$theme = Theme::of(
    FieldPart::class,
    static fn(FieldPart $part): string|null => match ($part) {
        FieldPart::CONTROL, FieldPart::CONTROL_SELECT => 'input',
        FieldPart::ERROR => 'error',
        FieldPart::INVALID => 'is-invalid',
        FieldPart::LABEL, FieldPart::LEGEND => 'label',
        FieldPart::WRAPPER => 'field',
        default => null,
    },
);

echo Field::tag()->theme($theme)->field(new FieldData('city', 'City', errors: ['This value is required.']));
```

<!-- prettier-ignore -->
```html
<div class="field">
<label class="label" for="city">City</label>
<input class="input is-invalid" id="city" name="city" type="text" aria-describedby="city-error" aria-invalid="true">
<div class="error" id="city-error">
This value is required.
</div>
</div>
```

The parts are elements and not components, so a `Recipe` for a part gives only its attributes. A recipe for a part of
the application can configure the whole field, as [floating labels](examples.md#look-that-changes-the-order) do.

## Accessibility

The field connects its elements as the HTML standard and WAI-ARIA 1.2 ask:

- The `for` of the label is the `id` of the control. A list is a `fieldset` with a `legend`, and one of radio buttons
  has the role `radiogroup`.
- `aria-describedby` names the hint and the errors, after the identifiers that the caller set. An element that is not
  rendered is not named.
- A control with errors has `aria-invalid="true"`. For radio buttons their group has it, because the role `radio` does
  not support it.
- An empty label leaves `aria-label` on the control, with the text of the data. To hide a label only from view, keep it
  and use a class: `->part(FieldPart::LABEL, 'visually-hidden')`.
- A person hears the errors on reaching the control. They are not a live region, because a page with several errors
  would announce all of them at once. For an error that a script inserts, add it:
  `->part(FieldPart::ERROR, ['role' => 'alert'])`.

### Identifiers

The `id` comes from the name: `Order[address][city]` gives `order-address-city`, and the hint and the errors add `-help`
and `-error`. A radio button adds its value, because its group shares one name.

The field cannot know what else the page has. When the same path appears twice, give the second field another `id`, and
its label, hint and errors follow. For two forms of the same class, give each one a name:
`$forms->create(Address::class, 'Billing')`.

```php
echo $field->field($form->field('email'));
echo $field->field($form->field('email'))->id('footer-email');
```

## Next steps

- 💡 [Usage examples](examples.md)
- 🧪 [Testing guide](testing.md)
