<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/ui-awesome/html-field" target="_blank">
        <img src="https://raw.githubusercontent.com/ui-awesome/.github/refs/heads/main/logo/ui_awesome.png" alt="UI Awesome" width="25%">
    </a>
    <h1 align="center">Html Field</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/ui-awesome/html-field/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-field/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/ui-awesome/html-field" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/ui-awesome/html-field.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/html-field/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fui-awesome%2Fhtml-field%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/ui-awesome/html-field/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-field/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>A fluent, immutable PHP library for rendering form fields bound to a form model.</strong><br>
    <em>Labels, hints, errors, and controls composed through application-scoped configuration.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html-field/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html-field/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

### Installation

```bash
composer require ui-awesome/html-field:^0.2
```

`FieldComponentName` and the explicit clearing behavior of `value(null)` require version `0.2.0` or later.

### Quick start

#### Change the billing email

A customer enters `accounts@example` instead of `accounts@example.com` for future invoices. Your application validates
the address and records the error on the form. `Field` renders the submitted value and the error so the customer can add
`.com` without retyping the address.

```php
<?php

use UIAwesome\FormModel\Attribute\{Hint, Label};
use UIAwesome\FormModel\BaseFormModel;
use UIAwesome\Html\Field\Field;

final class BillingForm extends BaseFormModel
{
    #[Label('Billing email')]
    #[Hint('We send invoices here. Your sign-in email stays the same.')]
    public string $email = '';
}

$form = new BillingForm();

$form->load(['BillingForm' => ['email' => 'accounts@example']]);

if (filter_var($form->email, FILTER_VALIDATE_EMAIL) === false) {
    $form->addError('email', 'Enter a complete address, such as accounts@example.com.');
}

echo Field::tag()
    ->formModel($form)
    ->property('email')
    ->control('email')
    ->render();
```

The input name `BillingForm[email]` matches the data passed to `load()`. The label targets the input, and
`aria-describedby` links the input to the hint.

<!-- prettier-ignore -->
```html
<div>
<label for="billingform-email">Billing email</label>
<input id="billingform-email" name="BillingForm[email]" type="email" value="accounts@example" aria-describedby="billingform-email-help">
<div id="billingform-email-help">
We send invoices here. Your sign-in email stays the same.
</div>
<div>
Enter a complete address, such as accounts@example.com.
</div>
</div>
```

#### Hints and validation errors

By default, the field shows the first property error after the control. To override the model's hint for this field,
call `hintContent()` after binding the property.

The automatic hint association requires nonempty content, a nonempty ID without HTML whitespace, a supported hint tag
configured through `hintTag()`, and `{hint}` in the field template. The outer `containerTag()` does not control this
association. Block and inline hint elements are supported. `hintTag(false)` renders bare content without adding a
reference. `hintId()` determines the emitted ID, ahead of `hintAttributes()`.

Existing control description tokens retain their first-occurrence order, with the hint ID appended only when absent.
Explicit field attributes override this derived association, and the model's final field configuration overrides both.
These overrides can replace or remove `aria-describedby`. The field leaves the override intact.

#### Replace the control and style the container

The default control is a text input. To supply your own email control, pass `UIAwesome\Html\Form\InputEmail::tag()` to
`input()`. The model's field configuration applies to the replacement control. Use `containerClass('form-group')` to
style the wrapper.

#### Semantic control factory

`Field` selects controls through `ControlFactory` and applies application-scoped recipes to the field, container,
control-specific input container and label, control, hint, error, prefix, and suffix contexts. Supply a `ThemeInterface`
implementation such as [the example theme below](#theme-component-names).

```php
use UIAwesome\Html\Core\Config\Config;
use UIAwesome\Html\Field\Factory\ControlFactory;
use UIAwesome\Html\Field\Field;

$config = new Config(theme: new AppTheme(), factory: new ControlFactory());

echo Field::tag()
    ->config($config)
    ->control('email')
    ->formModel(new BillingForm())
    ->property('email')
    ->render();
```

The default registry supports `checkbox`, `checkbox-list`, `email`, `password`, `radio`, `radio-list`, `select`, `text`,
and `textarea`. Registrations are immutable — derive a factory with `with()` to replace or extend them.

Compose `Select` and its typed `Option` objects with `ui-awesome/html`. The field passes the resolved model value to
`Select::value()`.

`CheckboxList`, `RadioList`, and `ChoiceItem` also come from `ui-awesome/html`. `Field` supplies the lists with checked
values, a name, validation state, a label, a hint, and errors.

#### Theme component names

`UIAwesome\Html\Field\Values\FieldComponentName` declares the identifiers for the default `field` context and control
registry. The shared slots are `field.container`, `field.control`, `field.hint`, `field.error`, `field.prefix`,
`field.suffix` and `field.label`. Each built-in control type also has `field.control.<type>`,
`field.input-container.<type>` and `field.label.<type>` slots. Match the backing values in the theme.

```php
use UIAwesome\Html\Core\Config\{Call, ComponentContext, Cookbook, Recipe};
use UIAwesome\Html\Core\Theme\ThemeInterface;
use UIAwesome\Html\Field\Values\FieldComponentName;

final class AppTheme implements ThemeInterface
{
    public function getName(): string
    {
        return 'app';
    }

    public function getRecipes(ComponentContext $context): iterable
    {
        $calls = match ($context->component) {
            FieldComponentName::FIELD_CONTAINER->value => [new Call('containerClass', 'mb-3')],
            FieldComponentName::FIELD_CONTROL_EMAIL->value => [new Call('class', 'form-control')],
            FieldComponentName::FIELD_LABEL->value => [new Call('labelClass', 'form-label')],
            default => [],
        };

        if ($calls !== []) {
            yield new Recipe("app.{$context->component}", new Cookbook(...$calls));
        }
    }
}
```

Identifiers built from a custom base context, such as `app.field`, or from control types registered through
`ControlFactory::with()` remain plain strings. `ComponentContext` in `ui-awesome/html-core` 0.9.2 accepts a string or a
string-backed enum and exposes the component as a string. Compare it with `FieldComponentName::FIELD->value`.

#### Explicit field values

Omitting `value()` keeps model fallback. Calling `value(null)` explicitly clears the bound value or selection instead of
falling back to the model. Checkbox and radio option values remain intact. For controls implementing
`ClearableContentInterface`, including `TextArea`, explicit null also clears previously composed content. Other content
implementations keep their existing contract. Non-null content binding retains its append behavior. Field values are
immutable, and the form model's final field configuration still takes precedence.

#### Strict field configurations

Form model field configurations are applied through the core config applier in strict mode, once per render, against the
final control. Choosing the control before or after binding produces the same configuration. An unavailable method
raises `ConfigException` at render time. Model binding runs first, so `value`, `id`, `name`, `checked`, and
`placeholder` entries can override the derived state. Use a nonempty method name with a single value or a positional
argument list, such as `['maxlength' => 10, 'class' => ['form-control']]`. Named arguments raise `InvalidFieldConfig`.

## Documentation

Practical guides for model-bound form fields, package checks, and upgrades.

- 📦 [Upgrade Guide](https://github.com/ui-awesome/html-field/blob/main/UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/ui-awesome/html-field/blob/main/docs/testing.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/html-field/reference/) generated
from the PHPDoc in `src/` are published at <https://yii2-framework.github.io/docs/extensions/html-field/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://yii2-framework.github.io/docs/project/ai-agents/) covers skill installation, client setup and
verification.

- 🤖 [`ui-awesome-html-field` skill](https://github.com/ui-awesome/html-field/blob/main/docs/agents.md): model binding,
  semantic controls, theme recipes, and label, hint and error rendering.

If the hosted documentation does not match the installed revision or is unavailable, use the
[repository guides](#documentation), the [skill source](skills/ui-awesome-html-field/SKILL.md), the source PHPDoc and
the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.3-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.3/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/ui-awesome/html-field.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/ui-awesome/html-field)
[![Total Downloads](https://img.shields.io/packagist/dt/ui-awesome/html-field.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/ui-awesome/html-field)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ui-awesome/html-field/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-field/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/ui-awesome/html-field/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F773914929%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/773914929?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/ui-awesome/html-field/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/ui-awesome/html-field)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-field/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/ui-awesome/html-field/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
