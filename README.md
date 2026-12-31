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
    <strong>Accessible form fields from typed data, with one theme</strong><br>
    <em>The control, its label, hint and errors, wired as HTML and WAI-ARIA ask</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html-field/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html-field/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

## Installation

```bash
composer require ui-awesome/html-field:^0.3
```

The package requires PHP `8.4` or later.

## Quick start

A customer sends a checkout with a wrong email address and without a city. The form keeps what the customer typed, and
each field shows its own error. The class says what the checkout needs, and the theme says how it looks.

```php
<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\form\InputEmail;
use uiawesome\model\attribute\Label;
use uiawesome\model\form\FormFactory;
use uiawesome\theme\Theme;

final readonly class Email
{
    public function __construct(public string $value)
    {
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Enter a complete address, such as ada@example.com.');
        }
    }
}

enum Shipping: string
{
    case STANDARD = 'standard';
    #[Label('Express (24 hours)')]
    case EXPRESS = 'express';
}

final readonly class Address
{
    public function __construct(public string $city, public string $street = '') {}
}

final readonly class Checkout
{
    public function __construct(
        #[Label('Email address', hint: 'We send the receipt here.')]
        public Email $email,
        public Address $address,
        #[Label('Shipping', placeholder: 'Choose one')]
        public Shipping $shipping,
        #[Label('Wrap it as a gift')]
        public bool $gift = false,
    ) {}
}

$theme = Theme::of(
    FieldPart::class,
    static fn(FieldPart $part): string|null => match ($part) {
        FieldPart::CHOICE => 'check',
        FieldPart::CONTROL, FieldPart::CONTROL_SELECT => 'input',
        FieldPart::ERROR => 'error',
        FieldPart::HINT => 'hint',
        FieldPart::INVALID => 'is-invalid',
        FieldPart::WRAPPER => 'field',
        default => null,
    },
);

$form = new FormFactory()
    ->create(Checkout::class)
    ->submit(
        [
            'Checkout' => [
                'email' => 'ada@example', 
                'address' => ['city' => ''], 
                'shipping' => 'express', 
                'gift' => '1',
            ],
        ],
    );

if ($form->isValid()) {
    echo $form->data()->email->value;

    return;
}

// One field with the theme serves the whole application, because every call returns another one.
$field = Field::tag()->theme($theme);

echo $field
    ->field($form->field('email'))
    ->control(InputEmail::class)
    ->attributes(['autocomplete' => 'email']), "\n";
echo $field->field($form->field('address.city')), "\n";
echo $field->field($form->field('shipping')), "\n";
echo $field->field($form->field('gift')), "\n";
```

<!-- prettier-ignore -->
```html
<div class="field">
<label for="checkout-email">Email address</label>
<input class="input is-invalid" id="checkout-email" name="Checkout[email]" type="email" value="ada@example" aria-describedby="checkout-email-help checkout-email-error" aria-invalid="true" required autocomplete="email">
<div class="hint" id="checkout-email-help">
We send the receipt here.
</div>
<div class="error" id="checkout-email-error">
Enter a complete address, such as ada@example.com.
</div>
</div>
<div class="field">
<label for="checkout-address-city">City</label>
<input class="input is-invalid" id="checkout-address-city" name="Checkout[address][city]" type="text" aria-describedby="checkout-address-city-error" aria-invalid="true" required>
<div class="error" id="checkout-address-city-error">
This value is required.
</div>
</div>
<div class="field">
<label for="checkout-shipping">Shipping</label>
<select class="input" id="checkout-shipping" name="Checkout[shipping]" required>
<option value="">
Choose one
</option>
<option value="standard">
Standard
</option>
<option value="express" selected>
Express (24 hours)
</option>
</select>
</div>
<div class="field">
<div class="check">
<input name="Checkout[gift]" type="hidden" value="0">
<input id="checkout-gift" name="Checkout[gift]" type="checkbox" value="1" checked>
<label for="checkout-gift">Wrap it as a gift</label>
</div>
</div>
```

The label, the hint and the error belong to the control for everyone: the label names it, and `aria-describedby` and
`aria-invalid` tell a screen reader what is wrong. An unchecked box sends `0` through the hidden input, so it can
replace a default of `true`.

## What the data decides

[`Form::field()`](https://github.com/ui-awesome/model/blob/main/docs/configuration.md#fields) of `ui-awesome/model`
gives the data. The type of the property suggests the control, and `control()` chooses another one.

| Data                            | Markup                                                                              |
| ------------------------------- | ----------------------------------------------------------------------------------- |
| `bool`                          | A checkbox with a hidden input for "no"                                             |
| Enum                            | A select with its options; `control(RadioList::class)` for radio buttons            |
| List of an enum                 | Checkboxes in a `fieldset`; `control(Select::class)` for a select of several values |
| `int`, `float`                  | A number, with the limits of `#[Range]`                                             |
| `#[Date('Y-m-d')]`              | A date; other formats give a month, a time, or a date with a time                   |
| `#[SensitiveParameter]`         | A password, whose value is never written                                            |
| Value object, `string`          | A text, with the length of `#[Range]`                                               |
| Required, placeholder and texts | `required` and `placeholder` where HTML allows them, the label and the hint         |

A value object is written as the text that the model gives for it, or as its string form. The package never reads its
properties.

## Themes

`FieldPart` names every element of a field, and [`ui-awesome/theme`](https://github.com/ui-awesome/theme) answers how
each one looks, with CSS classes or with attributes. The caller wins over the theme:

```php
echo $field
    ->field($form->field('email'))
    ->part(FieldPart::LABEL, 'visually-hidden')
    ->part(FieldPart::WRAPPER, ['class' => 'column', 'data-step' => 1])
    ->class('is-large');
```

`part()` sets classes and attributes of one element. The setters of a tag, such as `class()` or `attributes()`, are
those of the control. The
[configuration guide](https://github.com/ui-awesome/html-field/blob/main/docs/configuration.md) lists the parts.

## Trusted markup

A `string` is text, and it is always encoded: labels, hints, errors, prefixes, suffixes and options. Pass an object that
renders markup where you need it, such as `Em::tag()`, or `Markup` for trusted markup. Purify markup that comes from
users first, for example with [`ui-awesome/html-purifier`](https://github.com/ui-awesome/html-purifier).

```php
use uiawesome\html\core\Markup;
use uiawesome\html\purifier\Purifier;

$field = $field->hint(new Markup(new Purifier()->purify($note)));
```

## Benchmark

Version `0.3.0`, measured alone. It ran on one Ryzen 5 5600X with PHP `8.6.0`, OPcache enabled and JIT disabled. Time is
the PHPBench mode of ten iterations. On a desktop it varies by several percent between runs.

| Workload                                  | Time (µs) |
| ----------------------------------------- | --------: |
| Form of 20 fields                         |     519.5 |
| The same form with a theme for every part |     684.3 |
| One text field with a theme               |      24.9 |

Each row is the time to render fields whose data already exists; the cost of the model is not included. There is no
comparison with `0.2.0`, because `0.3.0` is a rewrite with another API and the old version cannot run these cases. See
the [methodology and results](https://github.com/ui-awesome/html-field/blob/main/docs/benchmark.md) for what the cases
do and what the numbers do not show.

## Documentation

For detailed configuration options and advanced usage.

- 📚 [Installation guide](https://github.com/ui-awesome/html-field/blob/main/docs/installation.md)
- ⚙️ [Configuration reference](https://github.com/ui-awesome/html-field/blob/main/docs/configuration.md)
- 💡 [Usage examples](https://github.com/ui-awesome/html-field/blob/main/docs/examples.md)
- 🧪 [Testing guide](https://github.com/ui-awesome/html-field/blob/main/docs/testing.md)
- 📊 [Benchmark](https://github.com/ui-awesome/html-field/blob/main/docs/benchmark.md)
- 🔄 [Upgrade guide](UPGRADE.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/html-field/reference/) generated
from the PHPDoc in `src/` are published at <https://yii2-framework.github.io/docs/extensions/html-field/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://yii2-framework.github.io/docs/project/ai-agents/) covers skill installation, client setup and
verification.

- 🤖 [`ui-awesome-html-field` skill](https://github.com/ui-awesome/html-field/blob/main/docs/agents.md): fields from
  typed data, controls, themes, and labels, hints and errors.

If the hosted documentation does not match the installed revision or is unavailable, use the
[repository guides](#documentation), the [skill source](skills/ui-awesome-html-field/SKILL.md), the source PHPDoc and
the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.4-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.4/en.php)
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
