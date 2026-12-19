---
name: ui-awesome-html-field
description: Use when binding PHP form models to immutable fields, choosing controls or debugging labels, hints, errors and theme recipes with ui-awesome/html-field. Exclude standalone HTML tags, validation rules, persistence and Yii ActiveForm widgets.
license: BSD-3-Clause
---

# Render model-bound HTML fields

Check the installed `ui-awesome/html-field` path, version and reference against the lockfile and actual source. This
package targets PHP `^8.3`. Follow `UIAwesome\Html\Field\Field` into `src/Base/AbstractField.php` and inspect the
installed form model and control when their behavior matters. Use guides and tests from the same revision if available.

## Bind the property and choose a control

- Start with `Field::tag()->formModel($form)->property('email')` for a `UIAwesome\FormModel\FormModelInterface`. Retain
  each returned instance. The default control is text. An incomplete binding renders an empty string. An unknown
  property raises `AttributeNotSet` once both the model and a nonempty property are present.
- Binding derives the ID, name, label, hint and hint ID. Set local overrides after binding. The field keeps the model
  object, so later model errors are visible at render time.
- Use `control('email')` for a semantic control or `input()` for a prepared control implementing both
  `AttributesInterface` and `RenderableInterface`. Compose options and choice items with `ui-awesome/html`.
- `Factory\ControlFactory` handles `field.control.<type>` for `checkbox`, `checkbox-list`, `email`, `password`, `radio`,
  `radio-list`, `select`, `text` and `textarea`. Derive a factory with `with()` and pass it to the application-scoped
  `Config`. Use a nonempty type without dots or whitespace. Class definitions must implement `FormControlInterface`. The
  factory calls `::tag()` for `BaseTag` subclasses to preserve their defaults. A closure receives the component context
  and must return a form control. Expect `ControlNotFound` for an unregistered context and `InvalidControl` for an
  incompatible result.

## Preserve value and configuration precedence

- Omitting `value()` reads the model. Explicit `value(null)` suppresses fallback and clears selections. Keep a checkbox
  or radio option's own value separate from its checked state. Pass multi-value selections through the control's
  `value()`. For `TextArea`, explicit null clears existing content through `ClearableContentInterface`, while a bound
  string appends to existing content.
- The field applies the model's `getFieldConfig($property)` entries once per render to the final control, after binding.
  This step stays strict even with a non-strict theme. It can override a fluent value, the ID, placeholder or checked
  state. Keep layout methods on the field or its theme.
- Key entries by method name. A non-array value supplies one argument. A list supplies positional arguments. Wrap a
  single array argument in a list, as in `['attributes' => [['data-id' => '42']]]`. Empty or non-string keys and named
  argument arrays raise `InvalidFieldConfig`. An unavailable control method raises
  `UIAwesome\Html\Core\Exception\ConfigException` at render time. Check field diagnostics against `Exception\Message`.

## Trace layout and accessible output

- Match `Values\FieldComponentName` backing values against the context's component string. Custom names remain strings.
  The default factory requires the `field.control.` prefix. A custom base may need a matching factory.
- When applying `config()`, a supplied input uses `field.control`. Semantic controls use `field.control.<type>`. At
  render time `ControlLayout` resolves `field.label` for both. Only semantic controls add `field.input-container.<type>`
  and `field.label.<type>`. Local layout settings take precedence, including `notLabel(false)` and per-key attributes.
- `HasInputContainer` optionally wraps the label and control. `HasInputTemplate` arranges `{label}` and `{input}` inside
  the outer template's `{field}`. Single checkboxes and radios default to input first. With `CanBeEnclosedByLabel`, keep
  a single control rendered once and its label text escaped. The default label target follows the final control ID.
  Choice lists keep a separate group label without `for` and handle enclosure on their items.
- `HasHint` encodes strings and preserves trusted renderable markup. Automatic `aria-describedby` needs nonempty
  content, a hint element, `{hint}` and a nonempty hint ID without HTML whitespace. `hintTag(false)` keeps the text
  without creating a reference. `hintId()` wins over hint attributes. Preserve control token order, remove duplicates
  and append a missing hint ID. Explicit field attributes and then model configuration can replace this association.
- `HasError` encodes model errors and displays the first by default. Use `showAllErrors()` for all messages.
  `errorContent()` is a fallback. `HasValidateClass` styles the control using the model's error and validation state.

## Verify the result

Render with the installed dependencies. Check exact markup, encoded text, label targets and description tokens. Compare
the original field with a derived field and render both twice. Exercise invalid configuration or explicit null when
relevant. In the package checkout, run `composer tests` and `composer static` for changes to field behavior.
