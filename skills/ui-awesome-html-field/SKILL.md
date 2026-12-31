---
name: ui-awesome-html-field
description: Use when rendering PHP form fields with ui-awesome/html-field from typed form data, choosing controls, theming field parts, or debugging labels, hints, errors and ARIA references. Exclude standalone HTML tags, validation rules, persistence and Yii ActiveForm widgets.
license: BSD-3-Clause
---

# Render form fields from typed data

Check the installed `ui-awesome/html-field` path, version and reference against the lockfile and the source. This
package targets PHP `^8.4`. It has three files: `src/Field.php`, `src/FieldPart.php` and `src/exception/Message.php`.
Follow them into the installed `ui-awesome/html` control and `ui-awesome/model` form when their behavior matters.

## Give a field its data

- Start with `Field::tag()->field($data)`, where `$data` is a `uiawesome\model\form\Field`.
  `Form::field('address.city')` creates it. Retain each returned instance: every setter returns another field, and a
  field without data throws `LogicException`.
- For another form model, create the data with `new \uiawesome\model\form\Field(name: ..., label: ..., value: ...)`. Do
  not add a dependency on the host to the package.
- The value always comes from the data. Use `Form::fill()` for initial values and `Form::withError()` for the error of a
  service. The widget has no setter for them.
- Pass objects with a string form, enums or scalars as the value. Never read the properties of a value object. An object
  without a string form throws `InvalidArgumentException`.

## Choose the control

- Without `control()`, the type of the data decides. Pass a class, such as `control(RadioList::class)`, to receive the
  options of the data. Pass an instance only when it brings its own options: the field does not add any.
- A nested object, or a list that is not a choice or files, throws `LogicException`. Render each field or item, such as
  `items.0.sku`.
- `attributes()`, `class()`, `id()` and the setters of global attributes belong to the control. Use `false` to drop a
  suggested boolean attribute: `attributes(['required' => false])`.
- Set `autocomplete` and `inputmode` where the field is rendered: the type does not tell their meaning. The type gives
  `step`: `any` for a `float`, `1` for a time with seconds and none for an `int`. Add `required` to a checkbox only when
  a person must check it.

## Theme the parts

- Build the look with `Theme::of(FieldPart::class, ...)` and give it to one field that the application shares:
  `Field::tag()->theme($theme)`. An answer is CSS classes or attributes; the closure of a recipe does not run for a
  part.
- Change one element with `part(FieldPart::WRAPPER, 'column')`. The caller wins, classes accumulate, and `null` removes
  an attribute of the theme. The order of the calls does not matter.
- `CHOICE`, `INPUT_GROUP` and `RANGE` are rendered only when they have attributes. `VALID` and `INVALID` join the part
  of the control. `LEGEND` replaces `LABEL` for lists, and `CHOICE_LABEL` belongs to checkboxes and radio buttons.
- To change the order or the template of a whole field, use a recipe for an enum of the application and pass its case to
  `theme($theme, Look::FLOATING)`.

## Keep the references

- A `string` is text and is encoded in `label()`, `hint()`, `prefix()` and `suffix()`. Pass an element, or trusted
  markup in a `uiawesome\html\core\Markup`, for anything else, and purify markup that comes from users.
- Do not write `for`, `aria-describedby` or `aria-invalid` by hand. An identifier that the caller sets on
  `FieldPart::HINT` or `FieldPart::ERROR` is followed. When the same path appears twice on a page, give one field
  another `id()`.
- Keep the hidden input of a checkbox and of a list before its control: it sends the empty choice.
- Hide a label with a class on `FieldPart::LABEL`, or on `CHOICE_LABEL` for a checkbox or a radio button and `LEGEND`
  for a list. With `label('')`, or a template without `{label}`, `aria-label` names the control.

## Verify the result

Render with the installed dependencies. Check the exact markup, the encoded text, that every `for` and
`aria-describedby` names an element, and that identifiers are unique. Submit invalid and then valid input, and compare a
derived field with the original one. In the package checkout, run `composer tests` and `composer static`.
