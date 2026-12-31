# Usage examples

Each example is complete: copy it to a file that loads the Composer autoloader.

## Choices

An enum gives the options. Radio buttons and checkboxes are a group with a legend.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\field\Field;
use uiawesome\html\form\RadioList;
use uiawesome\model\attribute\{Label, ListOf};
use uiawesome\model\form\FormFactory;

enum Channel: string
{
    case EMAIL = 'email';
    #[Label('Text message')]
    case SMS = 'sms';
}

final readonly class Alerts
{
    /**
     * @param list<Channel> $copies
     */
    public function __construct(
        #[Label('Send alerts by')]
        public Channel $channel,
        #[ListOf(Channel::class)]
        public array $copies = [],
    ) {}
}

$form = new FormFactory()->create(Alerts::class)->fill(['channel' => 'sms', 'copies' => ['email']]);

echo Field::tag()->field($form->field('channel'))->control(RadioList::class), "\n";
echo Field::tag()->field($form->field('copies')), "\n";
```

<!-- prettier-ignore -->
```html
<fieldset role="radiogroup">
<legend>
Send alerts by
</legend>
<div id="alerts-channel">
<input id="alerts-channel-0" name="Alerts[channel]" type="radio" value="email" required>
<label for="alerts-channel-0">Email</label>
<input id="alerts-channel-1" name="Alerts[channel]" type="radio" value="sms" checked required>
<label for="alerts-channel-1">Text message</label>
</div>
</fieldset>
<fieldset>
<legend>
Copies
</legend>
<input name="Alerts[copies]" type="hidden" value="">
<div id="alerts-copies">
<input id="alerts-copies-0" name="Alerts[copies][]" type="checkbox" value="email" checked>
<label for="alerts-copies-0">Email</label>
<input id="alerts-copies-1" name="Alerts[copies][]" type="checkbox" value="sms">
<label for="alerts-copies-1">Text message</label>
</div>
</fieldset>
```

## Prefix, suffix and limits

A text beside the control is encoded and has its own part. Markup, such as a button, is rendered as it is.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\form\Button;
use uiawesome\model\attribute\Range;
use uiawesome\model\form\FormFactory;
use uiawesome\theme\Theme;

final readonly class Offer
{
    public function __construct(
        #[Range(1, 5000)]
        public float $price = 9.5,
        #[Range(max: 12)]
        public string|null $coupon = null,
    ) {}
}

$theme = Theme::of(
    FieldPart::class,
    static fn(FieldPart $part): string|null => match ($part) {
        FieldPart::INPUT_GROUP => 'group',
        FieldPart::PREFIX, FieldPart::SUFFIX => 'group-text',
        default => null,
    },
);

$field = Field::tag()->theme($theme);
$form = new FormFactory()->create(Offer::class);

echo $field->field($form->field('price'))->prefix('€')->suffix('per month'), "\n";
echo $field->field($form->field('coupon'))->suffix(Button::tag()->type('button')->content('Apply')), "\n";
```

<!-- prettier-ignore -->
```html
<div>
<label for="offer-price">Price</label>
<div class="group">
<span class="group-text">€</span>
<input id="offer-price" name="Offer[price]" type="number" value="9.5" step="any" max="5000" min="1">
<span class="group-text">per month</span>
</div>
</div>
<div>
<label for="offer-coupon">Coupon</label>
<div class="group">
<input id="offer-coupon" name="Offer[coupon]" type="text" maxlength="12">
<button type="button">Apply</button>
</div>
</div>
```

## Look that changes the order

A part of the application stands for a whole field. Its recipe configures the field, here for a label that floats over
the control.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\field\{Field, FieldPart};
use uiawesome\model\form\Field as FieldData;
use uiawesome\theme\{Recipe, Theme};

enum Look
{
    case FLOATING;
}

$theme = Theme::compose(
    Theme::of(
        FieldPart::class,
        static fn(FieldPart $part): string|null => $part === FieldPart::CONTROL ? 'form-control' : null,
    ),
    Theme::of(
        Look::class,
        static fn(Look $look): Recipe => new Recipe(
            Field::class,
            ['placeholder' => ' '],
            static fn(Field $field): Field => $field
                ->part(FieldPart::WRAPPER, 'form-floating')
                ->template("{control}\n{label}\n{hint}\n{error}"),
        ),
    ),
);

echo Field::tag()->theme($theme, Look::FLOATING)->field(new FieldData('email', 'Email address')), "\n";
```

<!-- prettier-ignore -->
```html
<div class="form-floating">
<input class="form-control" id="email" name="email" type="text" placeholder=" ">
<label for="email">Email address</label>
</div>
```

## Fields of a Yii model

Rendering needs only the data, so any form model can give it. This function reads a `yii\base\Model`. It runs in a Yii
application, where `$model` is the model of the form and `$field` is a `Field::tag()` with the theme:

```php
use uiawesome\html\form\InputEmail;
use uiawesome\model\form\{Field as FieldData, InputType};
use yii\base\Model;
use yii\helpers\Html;

/**
 * @param array<int|string, string> $options
 */
function fieldData(
    Model $model,
    string $attribute,
    InputType $type = InputType::TEXT,
    array $options = [],
): FieldData {
    return new FieldData(
        name: Html::getInputName($model, $attribute),
        label: $model->getAttributeLabel($attribute),
        hint: $model->getAttributeHint($attribute),
        type: $type,
        required: $model->isAttributeRequired($attribute),
        options: $options,
        value: $model->{$attribute},
        errors: $model->getErrors($attribute),
    );
}

echo $field->field(fieldData($model, 'email'))->control(InputEmail::class);
echo $field->field(fieldData($model, 'topic', InputType::SELECT, ['sales' => 'Sales', 'help' => 'Help']));
echo $field->field(fieldData($model, 'remember', InputType::CHECKBOX));
```

`$model->load($request->post())` receives the names that the fields write.

## Next steps

- ⚙️ [Configuration reference](configuration.md)
- 🧪 [Testing guide](testing.md)
