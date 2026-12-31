# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.3.0

### Every project (0.3.0)

1. Upgrade PHP to `8.4` or later. A project on PHP `8.3`, or one that keeps `ui-awesome/form-model`, stays on `0.2.0`.

2. Update the package. `ui-awesome/form-model` is now part of `ui-awesome/model`, and `ui-awesome/html-attribute`,
   `ui-awesome/html-contracts`, `ui-awesome/html-interop` and `ui-awesome/html-mixin` of `ui-awesome/html-core`, so
   remove them from `composer.json` first:

   ```bash
   composer remove --no-update ui-awesome/form-model ui-awesome/html-attribute ui-awesome/html-contracts ui-awesome/html-interop ui-awesome/html-mixin
   composer require ui-awesome/html-field:^0.3 --with-all-dependencies
   ```

   If `composer.json` lists `ui-awesome/html`, `ui-awesome/html-core`, `ui-awesome/html-helper` or `ui-awesome/model`,
   add `ui-awesome/html:^0.8`, `ui-awesome/html-core:^0.10`, `ui-awesome/html-helper:^0.9` or `ui-awesome/model:^0.3` to
   the second command.

3. Rename the namespace in the imports of the project, here in `src` and `tests`:

   ```bash
   find src tests -name '*.php' -exec perl -pi -e 's/UIAwesome\\Html\\Field\\Exception\b/uiawesome\\html\\field\\exception/g; s/UIAwesome\\Html\\Field\b(?!\\(?:Base|Factory|Mixin|Values)\b)/uiawesome\\html\\field/g' {} +
   ```

   | Before                             | After                              |
   | ---------------------------------- | ---------------------------------- |
   | `UIAwesome\Html\Field\*`           | `uiawesome\html\field\*`           |
   | `UIAwesome\Html\Field\Exception\*` | `uiawesome\html\field\exception\*` |

   The namespaces `Base`, `Factory`, `Mixin` and `Values` were removed, and the command leaves their imports as they
   are. Remove them with the calls below.

4. Apply the [Model `0.3.0` guide](https://github.com/ui-awesome/model/blob/main/UPGRADE.md#030) to the form classes,
   and the [HTML `0.8.0` guide](https://github.com/ui-awesome/html/blob/main/UPGRADE.md#080) to the controls.

5. Replace how each field is rendered. A field without data throws `LogicException`:

   ```php
   // before
   $field = Field::tag()->config(new Config(new AppTheme(), new ControlFactory()));

   echo $field->formModel($form)->property('email')->control('email')->containerClass('column');

   // after
   $field = Field::tag()->theme($theme);

   echo $field->field($form->field('email'))->control(InputEmail::class)->part(FieldPart::WRAPPER, 'column');
   ```

### Only if the project does one of these (0.3.0)

- **Calls one of these methods or uses one of these classes.** They were removed:

  | Before                                                                       | After                                                               |
  | ---------------------------------------------------------------------------- | ------------------------------------------------------------------- |
  | `formModel($form)->property('email')`                                        | `field($form->field('email'))`                                      |
  | `getFormModel()`, `getProperty()`                                            | The form that you passed                                            |
  | `control('email')`, `input($control)`                                        | `control(InputEmail::class)`, `control($control)`                   |
  | `ControlFactory`, `ControlNotFound`, `InvalidControl`                        | `control()`, or nothing: the type of the property gives the control |
  | `value($value)`                                                              | `Form::fill()`                                                      |
  | `name($name)`                                                                | `#[Key]` in the form class                                          |
  | `errorContent()`, `showAllErrors()`                                          | `Form::withError()`; every error is shown                           |
  | `config($config, $context)`                                                  | `theme($theme)`                                                     |
  | `FieldComponentName`, `ControlLayout`                                        | `FieldPart`                                                         |
  | `validClass()`, `invalidClass()`                                             | `part()` with `FieldPart::VALID` or `FieldPart::INVALID`            |
  | `labelClass()`, `labelAttributes()`                                          | `part()` with `FieldPart::LABEL`, `CHOICE_LABEL` or `LEGEND`        |
  | `labelFor()`                                                                 | Remove it                                                           |
  | `containerClass()`, `hintClass()`, `errorClass()`, and their `*Attributes()` | `part()` with `FieldPart::WRAPPER`, `HINT` or `ERROR`               |
  | `prefixClass()`, `suffixClass()`, and their `*Attributes()`                  | `part()` with `FieldPart::PREFIX` or `SUFFIX`                       |
  | `inputContainerClass()`, `inputContainerAttributes()`                        | `part()` with `FieldPart::CHOICE` or `INPUT_GROUP`                  |
  | `hintContent()`                                                              | `hint()`                                                            |
  | `notLabel()`                                                                 | `label('')`                                                         |
  | `inputTemplate()`                                                            | `template()`                                                        |
  | `containerTag()`, `inputContainerTag()`, `hintTag()`, `errorTag()`           | Remove it; use `template()` to leave an element out                 |
  | `AttributeNotSet`                                                            | `InvalidArgumentException`, thrown by `Form::field()`               |
  | `#[FieldConfig]`, `InvalidFieldConfig`                                       | The calls on the field that renders the property                    |

- **Sets `template()` or `inputTemplate()`.** The template now covers the whole field. Use the tokens `{label}`,
  `{control}`, `{hint}` and `{error}`: `{input}` is `{control}`, and a hint or an error without its token is left out.
  `{field}`, `{prefix}` and `{suffix}` no longer exist in it.
- **Passes markup as a string to `prefix()`, `suffix()`, `label()` or `hint()`.** It is encoded. Pass an element, such
  as `Strong::tag()->content('$')`.
- **Handles the submitted data of a checkbox or a multiple choice.** A hidden input sends `0` for a checkbox of a `bool`
  that is not checked, and an empty value for a list without a choice. The name of a multiple select ends in `[]`.
- **Styles, scripts or tests the rendered markup.** Review these changes:
  - A list of checkboxes or radio buttons is a `<fieldset>` with a `<legend>`, with `role="radiogroup"` for radio
    buttons.
  - A select of an enum starts with an empty option, which has the placeholder.
  - A control with errors has `aria-invalid="true"`, and `aria-describedby` with the `id` of the hint and the errors.
  - A number has `step="any"` for a `float` and the limits of `#[Range]`, and a required value has `required`.
  - The prefix and the suffix are beside the control.
  - A control without a label has `aria-label`.
  - A password is never written in `value`.

## 0.2.0

### Every project (0.2.0)

1. Update the package. If `composer.json` lists `ui-awesome/html` or `ui-awesome/html-core`, set them to `^0.7.2` and
   `^0.9.2` first:

   ```bash
   composer require ui-awesome/html-field:^0.2 --with-all-dependencies
   ```

### Only if the project does one of these (0.2.0)

- **Calls `value(null)` to show the value of the model.** Remove the call. It now renders the control without a value.
